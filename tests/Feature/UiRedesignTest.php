<?php

namespace Tests\Feature;

use App\Exports\AttendanceHistoryExport;
use App\Models\Attendance;
use App\Models\Extracurricular;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\ViewErrorBag;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class UiRedesignTest extends TestCase
{
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Ekskulin');
        $response->assertSee('Masuk ke Akun');
        $response->assertSee('School planner login.jpeg');
    }

    public function test_paginator_uses_bootstrap_five_with_single_proportional_pagination(): void
    {
        $items = collect(range(1, 25))->map(fn ($i) => (object) ['id' => $i]);

        $paginator = new LengthAwarePaginator(
            $items->forPage(2, 10),
            $items->count(),
            10,
            2,
            ['path' => '/admin/students', 'query' => ['angkatan' => '2025']]
        );

        $html = $paginator->withQueryString()->links()->toHtml();

        $this->assertSame('pagination::bootstrap-5', Paginator::$defaultView);
        $this->assertStringContainsString('ekskulin-pagination-nav', $html);
        $this->assertStringContainsString('fa-chevron-left', $html);
        $this->assertStringContainsString('fa-chevron-right', $html);
        $this->assertStringContainsString('angkatan=2025', $html);
        $this->assertStringNotContainsString('class="w-5 h-5"', $html);
        $this->assertSame(1, substr_count($html, 'ekskulin-pagination-list'));
    }

    public function test_admin_views_render_cleanly_without_errors(): void
    {
        view()->share('errors', new ViewErrorBag());

        $admin = new User([
            'name' => 'Admin Sekolah',
            'username' => 'admin',
            'email' => 'admin@ekskulin.test',
        ]);
        $admin->id = 1;
        $this->be($admin);

        $wali = new User(['name' => 'Pak Budi', 'username' => 'budi', 'email' => 'budi@ekskulin.test']);
        $wali->id = 2;
        $wali->setRelation('userRoles', collect([new UserRole(['role' => 'wali_kelas'])]));

        $class = new SchoolClass(['nama_kelas' => 'XI PPLG 1', 'angkatan' => '2025', 'wali_kelas_id' => 2]);
        $class->id = 1;
        $class->students_count = 30;
        $class->setRelation('waliKelas', $wali);

        $ekskul = new Extracurricular([
            'nama_ekskul' => 'Pramuka',
            'nama_pembina' => 'Pak Budi',
            'guru_id' => 2,
            'hari' => 'Jumat',
            'deskripsi' => 'Kegiatan kepramukaan.',
        ]);
        $ekskul->id = 1;
        $ekskul->setRelation('guru', $wali);

        $student = new Student(['nis' => '2025001', 'nama' => 'Siti Rahma', 'id_kelas' => 1]);
        $student->id = 1;
        $student->setRelation('kelas', $class);
        $student->setRelation('extracurriculars', collect([$ekskul]));

        $attendance = new Attendance([
            'student_id' => 1,
            'extracurricular_id' => 1,
            'tanggal' => '2026-12-01',
            'status' => 'tidak_hadir',
            'status_validasi' => 'menunggu',
            'keterangan' => 'Belum ada keterangan',
            'validated_at' => null,
        ]);
        $attendance->id = 1;
        $attendance->setRelation('student', $student);
        $attendance->setRelation('extracurricular', $ekskul);
        $attendance->setRelation('validatedBy', $wali);

        $paginate = fn (Collection $items) => new LengthAwarePaginator(
            $items,
            25,
            10,
            1,
            ['path' => '/admin/test']
        );

        // Dashboard Admin
        $dashboardHtml = view('admin.dashboard', [
            'totalSiswa' => 120,
            'totalGuru' => 15,
            'totalEkskul' => 8,
            'totalKehadiran' => 340,
        ])->render();
        $this->assertStringContainsString('Total Siswa', $dashboardHtml);

        // Kelola Siswa + pagination + tombol Ubah/Hapus
        $studentsHtml = view('admin.students.index', [
            'students' => $paginate(collect([$student])),
            'angkatans' => collect([(object) ['angkatan' => '2025']]),
        ])->render();
        $this->assertStringContainsString('Siti Rahma', $studentsHtml);
        $this->assertStringContainsString('ekskulin-pagination-nav', $studentsHtml);
        $this->assertStringNotContainsString('class="w-5 h-5"', $studentsHtml);
        $this->assertSame(1, substr_count($studentsHtml, 'ekskulin-pagination-list'));

        // Create & Edit Siswa
        $this->assertStringContainsString('Form Data Siswa', view('admin.students.create', [
            'classes' => collect([$class]),
            'extracurriculars' => collect([$ekskul]),
        ])->render());

        $this->assertStringContainsString('Siti Rahma', view('admin.students.edit', [
            'student' => $student,
            'classes' => collect([$class]),
            'extracurriculars' => collect([$ekskul]),
        ])->render());

        // Kelas
        $this->assertStringContainsString('XI PPLG 1', view('admin.classes.index', [
            'classes' => $paginate(collect([$class])),
        ])->render());
        $this->assertStringContainsString('Form Data Kelas', view('admin.classes.create', [
            'waliKelas' => collect([$wali]),
        ])->render());
        $this->assertStringContainsString('XI PPLG 1', view('admin.classes.edit', [
            'class' => $class,
            'waliKelas' => collect([$wali]),
        ])->render());

        // Ekstrakurikuler
        $this->assertStringContainsString('Pramuka', view('admin.extracurriculars.index', [
            'extracurriculars' => $paginate(collect([$ekskul])),
        ])->render());
        $this->assertStringContainsString('Form Data Ekstrakurikuler', view('admin.extracurriculars.create', [
            'users' => collect([$wali]),
        ])->render());
        $this->assertStringContainsString('Pramuka', view('admin.extracurriculars.edit', [
            'extracurricular' => $ekskul,
            'users' => collect([$wali]),
        ])->render());

        // Pengguna
        $multiRoleUser = new User([
            'name' => 'Bu Sari',
            'username' => 'sari.wali',
            'email' => 'sari@ekskulin.test',
        ]);
        $multiRoleUser->id = 3;
        $multiRoleUser->setRelation('userRoles', collect([
            new UserRole(['role' => 'guru_eksku']),
            new UserRole(['role' => 'wali_kelas']),
        ]));

        $usersHtml = view('admin.users.index', [
            'users' => $paginate(collect([$wali, $multiRoleUser])),
        ])->render();
        $this->assertStringContainsString('Pak Budi', $usersHtml);
        $this->assertStringContainsString('<span class="ek-username">budi</span>', $usersHtml);
        $this->assertStringNotContainsString('<code>budi</code>', $usersHtml);
        $this->assertStringNotContainsString('Export Excel', $usersHtml);
        $this->assertStringContainsString('Form Data Pengguna', view('admin.users.create')->render());
        $this->assertStringContainsString('Pak Budi', view('admin.users.edit', [
            'user' => $wali,
        ])->render());

        // Rekap Kehadiran
        $this->assertStringContainsString('Tidak Hadir', view('admin.attendances.index', [
            'attendances' => $paginate(collect([$attendance])),
        ])->render());
        $this->assertStringContainsString('Form Data Absensi', view('admin.attendances.create', [
            'students' => collect([$student]),
            'extracurriculars' => collect([$ekskul]),
        ])->render());
        $this->assertStringContainsString('Edit Absensi', view('admin.attendances.edit', [
            'attendance' => $attendance,
            'students' => collect([$student]),
            'extracurriculars' => collect([$ekskul]),
        ])->render());

        // Validasi & Riwayat Admin
        $this->assertStringContainsString('Siti Rahma', view('admin.validations.index', [
            'attendances' => $paginate(collect([$attendance])),
        ])->render());

        $historyHtml = view('admin.validations.history', [
            'attendances' => $paginate(collect([$attendance])),
        ])->render();
        $this->assertStringContainsString('Riwayat Validasi Kehadiran', $historyHtml);
        $this->assertStringContainsString('Export Excel', $historyHtml);
        $this->assertStringContainsString('fa-file-excel', $historyHtml);
        $this->assertStringContainsString(route('admin.validations.history.export'), $historyHtml);
    }

    public function test_attendance_history_export_generates_formatted_xlsx(): void
    {
        $wali = new User(['name' => 'Pak Budi']);
        $class = new SchoolClass(['nama_kelas' => 'XI PPLG 1']);
        $student = new Student(['nis' => '2025001', 'nama' => 'Siti Rahma']);
        $student->setRelation('kelas', $class);
        $ekskul = new Extracurricular(['nama_ekskul' => 'Pramuka']);

        $attendance1 = new Attendance([
            'tanggal' => '2026-12-01',
            'status' => 'hadir',
            'status_validasi' => 'disetujui',
            'validated_at' => '2026-12-01 15:30:00',
        ]);
        $attendance1->setRelation('student', $student);
        $attendance1->setRelation('extracurricular', $ekskul);
        $attendance1->setRelation('validatedBy', $wali);

        $attendance2 = new Attendance([
            'tanggal' => '2026-12-02',
            'status' => 'tidak_hadir',
            'status_validasi' => 'ditolak',
            'validated_at' => '2026-12-02 10:15:00',
        ]);
        $attendance2->setRelation('student', $student);
        $attendance2->setRelation('extracurricular', $ekskul);
        $attendance2->setRelation('validatedBy', $wali);

        $export = new AttendanceHistoryExport('', '', '', collect([$attendance1, $attendance2]));

        $this->assertInstanceOf(FromCollection::class, $export);
        $this->assertInstanceOf(WithHeadings::class, $export);

        $binary = Excel::raw($export, \Maatwebsite\Excel\Excel::XLSX);
        $this->assertNotEmpty($binary);

        $tempFile = tempnam(sys_get_temp_dir(), 'ek_history_test_') . '.xlsx';
        file_put_contents($tempFile, $binary);

        $spreadsheet = IOFactory::load($tempFile);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $this->assertStringContainsString('LAPORAN RIWAYAT KEHADIRAN EKSTRAKURIKULER', (string) $rows[0][0]);
        $this->assertStringContainsString('Total Data: 2', (string) $rows[1][0]);
        $this->assertSame([
            'No',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Ekstrakurikuler',
            'Tanggal Kehadiran',
            'Status Kehadiran',
            'Hasil Validasi',
            'Validator',
            'Waktu Validasi',
        ], $rows[3]);

        $this->assertSame('Siti Rahma', $rows[4][2]);
        $this->assertSame('XI PPLG 1', $rows[4][3]);
        $this->assertSame('Hadir', $rows[4][6]);
        $this->assertSame('Disetujui', $rows[4][7]);
        $this->assertSame('Tidak Hadir', $rows[5][6]);
        $this->assertSame('Ditolak', $rows[5][7]);
        $this->assertSame('A5', $sheet->getFreezePane());

        @unlink($tempFile);
    }
}
