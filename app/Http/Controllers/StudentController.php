<?php

namespace App\Http\Controllers;

use App\Exports\StudentTemplateExport;
use App\Imports\StudentsImport;
use App\Models\Extracurricular;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->data($request);
        }

        $angkatans = SchoolClass::select('angkatan')
            ->distinct()
            ->orderBy('angkatan')
            ->get();

        return view('admin.students.index', compact('angkatans'));
    }

    /**
     * Endpoint server-side Yajra DataTables untuk daftar siswa.
     */
    public function data(Request $request): JsonResponse
    {
        $this->ensureAdmin();

        $query = Student::query()
            ->leftJoin('classes', 'students.id_kelas', '=', 'classes.id')
            ->leftJoin('users as wali', 'classes.wali_kelas_id', '=', 'wali.id')
            ->select([
                'students.id',
                'students.nis',
                'students.nama',
                'students.id_kelas',
                'classes.nama_kelas as nama_kelas',
                'classes.angkatan as angkatan',
                'wali.name as nama_wali_kelas',
            ])
            ->when($request->filled('angkatan'), function ($q) use ($request) {
                $q->where('classes.angkatan', $request->angkatan);
            });

        return DataTables::eloquent($query)
            ->editColumn('nis', fn (Student $student) => '<span class="fw-semibold">' . e($student->nis) . '</span>')
            ->editColumn('nama', fn (Student $student) => '<span class="fw-semibold" style="color: var(--ek-navy);">' . e($student->nama) . '</span>')
            ->editColumn('nama_kelas', function (Student $student) {
                if (!$student->nama_kelas) {
                    return '<span class="text-muted">-</span>';
                }

                return '<span class="ek-badge ek-badge-navy">' . e($student->nama_kelas) . '</span>';
            })
            ->editColumn('nama_wali_kelas', fn (Student $student) => e($student->nama_wali_kelas ?? '-'))
            ->filterColumn('nama_kelas', function ($q, $keyword) {
                $q->where('classes.nama_kelas', 'like', "%{$keyword}%");
            })
            ->filterColumn('nama_wali_kelas', function ($q, $keyword) {
                $q->where('wali.name', 'like', "%{$keyword}%");
            })
            ->orderColumn('nama_kelas', 'classes.nama_kelas $1')
            ->orderColumn('nama_wali_kelas', 'wali.name $1')
            ->addColumn('aksi', function (Student $student) {
                return view('admin.students.partials.actions', compact('student'))->render();
            })
            ->rawColumns(['nis', 'nama', 'nama_kelas', 'aksi'])
            ->toJson();
    }

    /**
     * Mengunduh file template Excel untuk import data siswa.
     */
    public function downloadTemplate(): BinaryFileResponse
    {
        $this->ensureAdmin();

        return Excel::download(
            new StudentTemplateExport(),
            'Template_Import_Siswa_Ekskulin.xlsx'
        );
    }

    /**
     * Memproses upload & import data siswa dari file Excel (.xlsx / .xls).
     */
    public function import(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:5120',
            ],
        ], [
            'file.required' => 'Silakan pilih file Excel yang akan diimpor.',
            'file.file' => 'Unggahan harus berupa file yang valid.',
            'file.mimes' => 'Format file harus .xlsx atau .xls.',
            'file.max' => 'Ukuran file Excel maksimal 5 MB.',
        ]);

        $import = new StudentsImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.students.index')
                ->with('error', 'File Excel tidak dapat dibaca. Pastikan file valid dan mengikuti format template (.xlsx atau .xls).');
        }

        $importedCount = $import->getImportedCount();
        $skippedCount = $import->getSkippedCount();
        $importErrors = $import->getErrors();

        if ($importedCount > 0 && $importErrors === []) {
            return redirect()
                ->route('admin.students.index')
                ->with('success', "Berhasil mengimpor {$importedCount} data siswa.");
        }

        if ($importedCount > 0 && $importErrors !== []) {
            return redirect()
                ->route('admin.students.index')
                ->with('success', "Berhasil mengimpor {$importedCount} data siswa. {$skippedCount} baris gagal divalidasi dan tidak disimpan.")
                ->with('import_errors', $importErrors);
        }

        return redirect()
            ->route('admin.students.index')
            ->with('error', 'Import gagal. Tidak ada data siswa baru yang disimpan.')
            ->with('import_errors', $importErrors);
    }

    public function create()
    {
        $classes = SchoolClass::all();

        $extracurriculars = Extracurricular::orderBy('nama_ekskul')
            ->get();

        return view('admin.students.create', compact(
            'classes',
            'extracurriculars'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'nama' => 'required',
            'id_kelas' => 'required|exists:classes,id',
            'extracurricular_ids' => 'nullable|array',
            'extracurricular_ids.*' => 'exists:extracurriculars,id',
        ]);

        $student = Student::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'id_kelas' => $request->id_kelas,
        ]);

        $student->extracurriculars()->sync(
            $request->input('extracurricular_ids', [])
        );

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::all();

        $extracurriculars = Extracurricular::orderBy('nama_ekskul')
            ->get();

        $student->load('extracurriculars');

        return view('admin.students.edit', compact(
            'student',
            'classes',
            'extracurriculars'
        ));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nama' => 'required',
            'id_kelas' => 'required|exists:classes,id',
            'extracurricular_ids' => 'nullable|array',
            'extracurricular_ids.*' => 'exists:extracurriculars,id',
        ]);

        $student->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'id_kelas' => $request->id_kelas,
        ]);

        if ($request->has('extracurricular_ids')) {
            $student->extracurriculars()->sync(
                $request->input('extracurricular_ids', [])
            );
        }

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        $isAdmin = UserRole::where('user_id', Auth::id())
            ->where('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            abort(403, 'Kamu tidak memiliki akses.');
        }
    }
}
