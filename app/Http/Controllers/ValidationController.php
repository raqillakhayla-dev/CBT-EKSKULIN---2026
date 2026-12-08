<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ValidationController extends Controller
{

    public function index()
    {
        $userId = Auth::id();

        $isAdmin = UserRole::where('user_id', $userId)
            ->where('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendances = Attendance::with([
            'student',
            'extracurricular'
        ])
            ->where('status_validasi', 'menunggu')
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('admin.validations.index', compact('attendances'));
    }

    public function approve($id)
    {
        $userId = Auth::id();

        $isAdmin = UserRole::where('user_id', $userId)
            ->where('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendance = Attendance::where('status_validasi', 'menunggu')
            ->findOrFail($id);

        $attendance->status_validasi = 'disetujui';
        $attendance->validated_by = $userId;
        $attendance->validated_at = now();
        $attendance->save();

        return redirect()->route('admin.validations.index')
            ->with('success', 'Kehadiran berhasil disetujui.');
    }

    public function reject($id)
    {
        $userId = Auth::id();

        $isAdmin = UserRole::where('user_id', $userId)
            ->where('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendance = Attendance::where('status_validasi', 'menunggu')
            ->findOrFail($id);

        $attendance->status_validasi = 'ditolak';
        $attendance->validated_by = $userId;
        $attendance->validated_at = now();
        $attendance->save();

        return redirect()->route('admin.validations.index')
            ->with('success', 'Kehadiran berhasil ditolak.');
    }

    public function history()
    {
        $userId = Auth::id();

        $isAdmin = UserRole::where('user_id', $userId)
            ->where('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendances = Attendance::with([
            'student',
            'extracurricular',
            'validatedBy'
        ])
            ->whereIn('status_validasi', [
                'disetujui',
                'ditolak'
            ])
            ->orderBy('validated_at', 'desc')
            ->paginate(10);

        return view('admin.validations.history', compact('attendances'));
    }


    public function waliIndex()
    {
        $userId = Auth::id();

        $isWaliKelas = UserRole::where('user_id', $userId)
            ->where('role', 'wali_kelas')
            ->exists();

        if (!$isWaliKelas) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendances = Attendance::with([
            'student.kelas',
            'extracurricular'
        ])
            ->whereIn('status', ['tidak_hadir', 'sakit', 'izin'])
            ->whereHas('student.kelas', function ($query) use ($userId) {
                $query->where('wali_kelas_id', $userId);
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('wali-kelas.index', compact('attendances'));
    }

    public function waliApprove(Request $request, $id)
    {
        $userId = Auth::id();

        $isWaliKelas = UserRole::where('user_id', $userId)
            ->where('role', 'wali_kelas')
            ->exists();

        if (!$isWaliKelas) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $request->validate([
            'status' => 'required|in:sakit,izin',
        ]);

        $attendance = Attendance::whereIn('status', [
                'tidak_hadir', 'sakit', 'izin'
            ])
            ->whereHas('student.kelas', function ($query) use ($userId) {
                $query->where('wali_kelas_id', $userId);
            })
            ->findOrFail($id);

        $attendance->status = $request->status;
        $attendance->status_validasi = 'disetujui';
        $attendance->validated_by = $userId;
        $attendance->validated_at = now();
        $attendance->save();

        return redirect()
            ->route('wali-kelas.validations.index')
            ->with('success', 'Validasi berhasil disimpan atau diperbarui.');
    }

    public function waliReject($id)
    {
        $userId = Auth::id();

        $isWaliKelas = UserRole::where('user_id', $userId)
            ->where('role', 'wali_kelas')
            ->exists();

        if (!$isWaliKelas) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendance = Attendance::whereIn('status', [
                'tidak_hadir', 'sakit', 'izin'
            ])
            ->whereHas('student.kelas', function ($query) use ($userId) {
                $query->where('wali_kelas_id', $userId);
            })
            ->findOrFail($id);

        $attendance->status = 'tidak_hadir';
        $attendance->status_validasi = 'ditolak';
        $attendance->validated_by = $userId;
        $attendance->validated_at = now();
        $attendance->save();

        return redirect()
            ->route('wali-kelas.validations.index')
            ->with('success', 'Validasi berhasil ditolak atau diperbarui.');
    }

    public function waliHistory()
    {
        $userId = Auth::id();

        $isWaliKelas = UserRole::where('user_id', $userId)
            ->where('role', 'wali_kelas')
            ->exists();

        if (!$isWaliKelas) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $attendances = Attendance::with([
            'student.kelas',
            'extracurricular',
            'validatedBy'
        ])
            ->whereIn('status_validasi', [
                'disetujui',
                'ditolak'
            ])
            ->whereHas('student.kelas', function ($query) use ($userId) {
                $query->where('wali_kelas_id', $userId);
            })
            ->orderBy('validated_at', 'desc')
            ->paginate(10);

        return view('wali-kelas.history', compact('attendances'));
    }

}
