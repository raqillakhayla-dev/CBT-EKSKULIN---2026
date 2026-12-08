<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Extracurricular;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
   public function index(Request $request)
{
    $query = Attendance::with(['student', 'extracurricular']);

    if ($request->status_validasi) {
        $query->where('status_validasi', $request->status_validasi);
    }

    $attendances = $query
        ->orderBy('tanggal', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('admin.attendances.index', compact('attendances'));
}

    public function create()
    {
        $students = Student::orderBy('nama')->get();
        $extracurriculars = Extracurricular::orderBy('nama_ekskul')->get();

        return view('admin.attendances.create', compact(
            'students',
            'extracurriculars'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'extracurricular_id' => 'required|exists:extracurriculars,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit',
            'keterangan' => 'nullable|string',
        ]);

        Attendance::create($request->all());

        return redirect()->route('admin.attendances.index')
            ->with('success', 'Absensi berhasil ditambahkan.');
    }


public function edit($id)
{
    $attendance = Attendance::findOrFail($id);

    $students = Student::orderBy('nama')->get();
    $extracurriculars = Extracurricular::orderBy('nama_ekskul')->get();

    return view('admin.attendances.edit', compact(
        'attendance',
        'students',
        'extracurriculars'
    ));
}

public function update(Request $request, $id)
{
    $attendance = Attendance::findOrFail($id);

    $request->validate([
        'student_id' => 'required|exists:students,id',
        'extracurricular_id' => 'required|exists:extracurriculars,id',
        'tanggal' => 'required|date',
        'status' => 'required|in:hadir,izin,sakit',
        'keterangan' => 'nullable|string',
    ]);

    $attendance->update($request->only([
        'student_id',
        'extracurricular_id',
        'tanggal',
        'status',
        'keterangan',
    ]));

    return redirect()->route('admin.attendances.index')
        ->with('success', 'Absensi berhasil diperbarui.');
}

public function destroy($id)
{
    $attendance = Attendance::findOrFail($id);

    $attendance->delete();

    return redirect()->route('admin.attendances.index')
        ->with('success', 'Absensi berhasil dihapus.');
}

}
