<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class StudentImportAndDataTablesTest extends TestCase
{
    private User $admin;
    private User $guru;
    private User $wali1;
    private User $wali2;
    private SchoolClass $class1;
    private SchoolClass $class2;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role');
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');
            $table->string('angkatan');
            $table->foreignId('wali_kelas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('nama');
            $table->foreignId('id_kelas')->constrained('classes')->restrictOnDelete();
            $table->foreignId('id_wali_kelas')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        $this->admin = User::create([
            'name' => 'Admin Sekolah',
            'username' => 'admin',
            'email' => 'admin@ekskulin.test',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create(['user_id' => $this->admin->id, 'role' => 'admin']);

        $this->guru = User::create([
            'name' => 'Guru Biasa',
            'username' => 'guru',
            'email' => 'guru@ekskulin.test',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create(['user_id' => $this->guru->id, 'role' => 'guru_eksku']);

        $this->wali1 = User::create([
            'name' => 'Bu Rina',
            'username' => 'rina',
            'email' => 'rina@ekskulin.test',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create(['user_id' => $this->wali1->id, 'role' => 'wali_kelas']);

        $this->wali2 = User::create([
            'name' => 'Pak Dedi',
            'username' => 'dedi',
            'email' => 'dedi@ekskulin.test',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create(['user_id' => $this->wali2->id, 'role' => 'wali_kelas']);

        $this->class1 = SchoolClass::create([
            'nama_kelas' => 'XI PPLG 1',
            'angkatan' => '2026',
            'wali_kelas_id' => $this->wali1->id,
        ]);

        $this->class2 = SchoolClass::create([
            'nama_kelas' => 'XII DKV 1',
            'angkatan' => '2025',
            'wali_kelas_id' => $this->wali2->id,
        ]);
    }

    private function createExcelUpload(array $rows, string $filename = 'import_siswa.xlsx'): UploadedFile
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        foreach ($rows as $rowIndex => $row) {
            foreach ($row as $colIndex => $value) {
                $colLetter = chr(65 + $colIndex);
                $sheet->setCellValue($colLetter . ($rowIndex + 1), $value);
            }
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'ek_test_import_') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempPath);

        return new UploadedFile(
            $tempPath,
            $filename,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );
    }

    public function test_admin_can_download_student_excel_template(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.students.template'));
        $response->assertOk();

        $file = $response->getFile();
        $spreadsheet = IOFactory::load($file->getPathname());
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $this->assertSame(['NIS', 'Nama Siswa', 'Nama Kelas', 'Angkatan'], $rows[0]);
        $this->assertCount(3, $rows);
    }

    public function test_non_admin_cannot_access_import_template_or_datatables_endpoints(): void
    {
        $this->actingAs($this->guru);

        $this->get(route('admin.students.template'))->assertForbidden();
        $this->get(route('admin.students.data'))->assertForbidden();

        $upload = $this->createExcelUpload([
            ['NIS', 'Nama Siswa', 'Nama Kelas', 'Angkatan'],
            ['90001', 'Siswa Test', 'XI PPLG 1', '2026'],
        ]);

        $this->post(route('admin.students.import'), ['file' => $upload])->assertForbidden();
        $this->assertSame(0, Student::count());
    }

    public function test_import_valid_and_invalid_rows_with_detailed_errors_and_no_overwrites(): void
    {
        // Siswa lama yang tidak boleh tertimpa
        Student::create([
            'nis' => '10001',
            'nama' => 'Siswa Lama Asli',
            'id_kelas' => $this->class1->id,
            'id_wali_kelas' => $this->wali1->id,
        ]);

        $upload = $this->createExcelUpload([
            ['NIS', 'Nama Siswa', 'Nama Kelas', 'Angkatan'],
            ['10002', 'Andi Pratama', 'XI PPLG 1', '2026'],     // Baris 2: Valid
            ['10001', 'Penimpa NIS Lama', 'XI PPLG 1', '2026'], // Baris 3: Duplikat DB
            ['10002', 'Duplikat File', 'XI PPLG 1', '2026'],    // Baris 4: Duplikat dalam file
            ['10003', 'Kelas Salah', 'X TKJ 9', '2026'],        // Baris 5: Kelas tidak ditemukan
            ['10004', 'Angkatan Salah', 'XI PPLG 1', '2024'],   // Baris 6: Angkatan tidak sesuai
            ['', 'Tanpa NIS', 'XI PPLG 1', '2026'],             // Baris 7: NIS kosong
            ['10005', 'Budi Santoso', 'XII DKV 1', '2025'],     // Baris 8: Valid
        ]);

        $this->actingAs($this->admin);

        $response = $this->post(route('admin.students.import'), ['file' => $upload]);
        $response->assertRedirect(route('admin.students.index'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('import_errors');

        $errors = session('import_errors');
        $this->assertCount(5, $errors);
        $this->assertStringContainsString('Baris 3', $errors[0]);
        $this->assertStringContainsString('sudah terdaftar', $errors[0]);
        $this->assertStringContainsString('Baris 4', $errors[1]);
        $this->assertStringContainsString('duplikat', $errors[1]);
        $this->assertStringContainsString('Baris 5', $errors[2]);
        $this->assertStringContainsString('tidak ditemukan', $errors[2]);
        $this->assertStringContainsString('Baris 6', $errors[3]);
        $this->assertStringContainsString('tidak sesuai', $errors[3]);
        $this->assertStringContainsString('Baris 7', $errors[4]);
        $this->assertStringContainsString('NIS wajib diisi', $errors[4]);

        // Siswa lama tetap aman tidak tertimpa
        $oldStudent = Student::where('nis', '10001')->firstOrFail();
        $this->assertSame('Siswa Lama Asli', $oldStudent->nama);

        // 2 siswa valid berhasil masuk dengan id_kelas dan id_wali_kelas yang tepat
        $this->assertSame(3, Student::count());

        $andi = Student::where('nis', '10002')->firstOrFail();
        $this->assertSame($this->class1->id, $andi->id_kelas);
        $this->assertSame($this->wali1->id, $andi->id_wali_kelas);

        $budi = Student::where('nis', '10005')->firstOrFail();
        $this->assertSame($this->class2->id, $budi->id_kelas);
        $this->assertSame($this->wali2->id, $budi->id_wali_kelas);
    }

    public function test_yajra_datatables_server_side_search_sort_pagination_and_filter(): void
    {
        for ($i = 1; $i <= 14; $i++) {
            Student::create([
                'nis' => '2026' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'nama' => 'Murid ' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'id_kelas' => $i <= 11 ? $this->class1->id : $this->class2->id,
                'id_wali_kelas' => $i <= 11 ? $this->wali1->id : $this->wali2->id,
            ]);
        }

        $this->actingAs($this->admin);

        // Halaman 1 (10 data) + kolom aksi Ubah/Hapus
        $page1 = $this->getJson(route('admin.students.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'columns' => [
                ['data' => 'nis', 'name' => 'students.nis', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama', 'name' => 'students.nama', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_kelas', 'name' => 'classes.nama_kelas', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_wali_kelas', 'name' => 'wali.name', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
            ],
            'order' => [['column' => 1, 'dir' => 'asc']],
        ]));

        $page1->assertOk();
        $json1 = $page1->json();
        $this->assertSame(14, $json1['recordsTotal']);
        $this->assertSame(14, $json1['recordsFiltered']);
        $this->assertCount(10, $json1['data']);
        $this->assertStringContainsString('Ubah', $json1['data'][0]['aksi']);
        $this->assertStringContainsString('Hapus', $json1['data'][0]['aksi']);

        // Halaman 2 (4 data)
        $page2 = $this->getJson(route('admin.students.data', [
            'draw' => 2,
            'start' => 10,
            'length' => 10,
            'columns' => [
                ['data' => 'nis', 'name' => 'students.nis', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama', 'name' => 'students.nama', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_kelas', 'name' => 'classes.nama_kelas', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_wali_kelas', 'name' => 'wali.name', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
            ],
            'order' => [['column' => 1, 'dir' => 'asc']],
        ]));
        $this->assertCount(4, $page2->json('data'));

        // Pencarian Yajra berdasarkan nama siswa / wali kelas
        $searchRes = $this->getJson(route('admin.students.data', [
            'draw' => 3,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Pak Dedi'],
            'columns' => [
                ['data' => 'nis', 'name' => 'students.nis', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama', 'name' => 'students.nama', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_kelas', 'name' => 'classes.nama_kelas', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_wali_kelas', 'name' => 'wali.name', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
            ],
        ]));
        $this->assertSame(3, $searchRes->json('recordsFiltered'));

        // Filter Angkatan 2025
        $angkatanRes = $this->getJson(route('admin.students.data', [
            'draw' => 4,
            'start' => 0,
            'length' => 10,
            'angkatan' => '2025',
            'columns' => [
                ['data' => 'nis', 'name' => 'students.nis', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama', 'name' => 'students.nama', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_kelas', 'name' => 'classes.nama_kelas', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_wali_kelas', 'name' => 'wali.name', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
            ],
        ]));
        $this->assertSame(3, $angkatanRes->json('recordsTotal'));

        // Sorting descending pada NIS
        $sortRes = $this->getJson(route('admin.students.data', [
            'draw' => 5,
            'start' => 0,
            'length' => 10,
            'columns' => [
                ['data' => 'nis', 'name' => 'students.nis', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama', 'name' => 'students.nama', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_kelas', 'name' => 'classes.nama_kelas', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_wali_kelas', 'name' => 'wali.name', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'aksi', 'name' => 'aksi', 'searchable' => 'false', 'orderable' => 'false'],
            ],
            'order' => [['column' => 0, 'dir' => 'desc']],
        ]));
        $this->assertStringContainsString('2026014', $sortRes->json('data.0.nis'));
    }

    public function test_import_rejects_invalid_file_type_and_bad_headers_and_crud_remains_intact(): void
    {
        $this->actingAs($this->admin);

        // File bukan Excel ditolak oleh validasi Laravel
        $badFile = UploadedFile::fake()->create('siswa.txt', 10, 'text/plain');
        $this->post(route('admin.students.import'), ['file' => $badFile])
            ->assertSessionHasErrors('file');

        // File Excel dengan header tidak sesuai ditolak dengan pesan yang jelas
        $wrongHeaderExcel = $this->createExcelUpload([
            ['Kolom Salah', 'Nama'],
            ['12345', 'Andi'],
        ]);
        $this->post(route('admin.students.import'), ['file' => $wrongHeaderExcel])
            ->assertRedirect(route('admin.students.index'))
            ->assertSessionHas('error')
            ->assertSessionHas('import_errors');

        // CRUD Tambah/Edit/Hapus siswa tetap berfungsi normal
        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ekskul');
            $table->string('nama_pembina')->nullable();
            $table->foreignId('guru_id')->nullable();
            $table->string('hari')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('extracurricular_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('extracurricular_id');
            $table->foreignId('student_id');
            $table->timestamps();
        });

        $this->post(route('admin.students.store'), [
            'nis' => '55001',
            'nama' => 'Siswa Manual',
            'id_kelas' => $this->class1->id,
        ])->assertRedirect(route('admin.students.index'));

        $manual = Student::where('nis', '55001')->firstOrFail();

        $this->get(route('admin.students.edit', $manual->id))->assertOk();
        $this->put(route('admin.students.update', $manual->id), [
            'nis' => '55001',
            'nama' => 'Siswa Manual Diubah',
            'id_kelas' => $this->class2->id,
        ])->assertRedirect(route('admin.students.index'));

        $this->assertSame('Siswa Manual Diubah', $manual->fresh()->nama);

        $this->delete(route('admin.students.destroy', $manual->id))
            ->assertRedirect(route('admin.students.index'));
        $this->assertNull(Student::find($manual->id));
    }
}
