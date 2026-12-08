<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Extracurricular;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with([
    'kelas.waliKelas',
    'extracurriculars'
])
            ->when($request->angkatan, function ($query) use ($request) {
                $query->whereHas('kelas', function ($query) use ($request) {
                    $query->where('angkatan', $request->angkatan);
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $angkatans = SchoolClass::select('angkatan')
            ->distinct()
            ->orderBy('angkatan')
            ->get();

        return view('admin.students.index', compact(
            'students',
            'angkatans'
        ));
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
}
