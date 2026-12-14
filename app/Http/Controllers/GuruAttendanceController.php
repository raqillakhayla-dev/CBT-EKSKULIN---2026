<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Extracurricular;
use App\Models\UserRole;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruAttendanceController extends Controller
{
    public function store(Request $request)
    {
        $userId = Auth::id();

        $isGuruEkskul = UserRole::where('user_id', $userId)
            ->where('role', 'guru_eksku')
            ->exists();

        if (!$isGuruEkskul) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'extracurricular_id' => 'required|exists:extracurriculars,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,tidak_hadir',
            'hasil_validasi' => 'nullable|in:sakit,izin,ditolak',
        ]);

        $extracurricular = Extracurricular::where('guru_id', $userId)
            ->findOrFail($request->extracurricular_id);

        $isMember = $extracurricular->students()
            ->where('students.id', $request->student_id)
            ->exists();

        if (!$isMember) {
            abort(403, 'Siswa bukan anggota ekstrakurikuler ini.');
        }

        $attendanceExists = Attendance::where('student_id', $request->student_id)
            ->where('extracurricular_id', $request->extracurricular_id)
            ->where('tanggal', $request->tanggal)
            ->exists();

        if ($attendanceExists) {
            return redirect()->route('guru.dashboard', [
                'extracurricular_id' => $request->extracurricular_id,
                'tanggal' => $request->tanggal,
            ])->with('error', 'Absensi siswa sudah tercatat.');
        }

        $student = Student::with('kelas')->findOrFail($request->student_id);

        $isWaliKelasSiswa = $student->kelas
            && (int) $student->kelas->wali_kelas_id === (int) $userId;

        $statusKehadiran = $request->status;
        $statusValidasi = $request->status === 'tidak_hadir'
            ? 'menunggu'
            : 'disetujui';

        
        $validatedBy = $request->status === 'hadir'
        ? $userId
        : null;

        $validatedAt = $request->status === 'hadir'
        ? now()
        : null;


        if (
            $request->status === 'tidak_hadir'
            && $request->filled('hasil_validasi')
            && $isWaliKelasSiswa
        ) {
            if ($request->hasil_validasi === 'sakit') {
                $statusKehadiran = 'sakit';
                $statusValidasi = 'disetujui';
            } elseif ($request->hasil_validasi === 'izin') {
                $statusKehadiran = 'izin';
                $statusValidasi = 'disetujui';
            } elseif ($request->hasil_validasi === 'ditolak') {
                $statusKehadiran = 'tidak_hadir';
                $statusValidasi = 'ditolak';
            }

            $validatedBy = $userId;
            $validatedAt = now();
        }

        Attendance::create([
            'student_id' => $request->student_id,
            'extracurricular_id' => $request->extracurricular_id,
            'tanggal' => $request->tanggal,
            'status' => $statusKehadiran,
            'status_validasi' => $statusValidasi,
            'validated_by' => $validatedBy,
            'validated_at' => $validatedAt,
        ]);

        $pesan = $statusValidasi === 'menunggu'
            ? 'Absensi berhasil disimpan dan menunggu validasi Wali Kelas.'
            : 'Absensi dan validasi berhasil disimpan.';

        return redirect()->route('guru.dashboard', [
            'extracurricular_id' => $request->extracurricular_id,
            'tanggal' => $request->tanggal,
        ])->with('success', $pesan);
    }



public function validateAbsence(Request $request, $id)
{
    $userId = Auth::id();


    $isWaliKelas = UserRole::where('user_id', $userId)
        ->where('role', 'wali_kelas')
        ->exists();

    if (!$isWaliKelas) {
        abort(403, 'Kamu tidak memiliki akses.');
    }

    $request->validate([
        'status' => 'required|in:sakit,izin,ditolak',
    ]);


    $attendance = Attendance::with([
        'student.kelas',
        'extracurricular'
    ])
        ->whereHas('student.kelas', function ($query) use ($userId) {
            $query->where('wali_kelas_id', $userId);
        })
        ->findOrFail($id);

    if ($attendance->status === 'hadir') {
        return back()->with(
            'error',
            'Absensi siswa yang hadir tidak perlu divalidasi.'
        );
    }

    if ($request->status === 'sakit') {
        $attendance->status = 'sakit';
        $attendance->status_validasi = 'disetujui';
    } elseif ($request->status === 'izin') {
        $attendance->status = 'izin';
        $attendance->status_validasi = 'disetujui';
    } else {
        $attendance->status = 'tidak_hadir';
        $attendance->status_validasi = 'ditolak';
    }

    $attendance->validated_by = $userId;
    $attendance->validated_at = now();
    $attendance->save();

    return back()->with(
        'success',
        'Hasil validasi berhasil diperbarui.'
    );
}


}
