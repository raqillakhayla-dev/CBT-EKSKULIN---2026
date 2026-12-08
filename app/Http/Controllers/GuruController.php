<?php

namespace App\Http\Controllers;

use App\Models\UserRole;
use App\Models\Extracurricular;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function dashboard(Request $request)
    {
        $userId = Auth::id();

        $isGuruEkskul = UserRole::where('user_id', $userId)
            ->where('role', 'guru_eksku')
            ->exists();

        $isWaliKelas = UserRole::where('user_id', $userId)
            ->where('role', 'wali_kelas')
            ->exists();

        if (!$isGuruEkskul) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $extracurriculars = Extracurricular::where('guru_id', $userId)
            ->orderBy('nama_ekskul')
            ->get();

        $totalEkskul = $extracurriculars->count();

        $selectedEkskulId = $request->input(
            'extracurricular_id',
            $extracurriculars->first()?->id
        );

        $selectedEkskul = $extracurriculars->firstWhere(
            'id',
            $selectedEkskulId
        );

        $tanggal = $request->input('tanggal', now()->toDateString());

        $students = $selectedEkskul
            ? $selectedEkskul->students()
                ->with([
                    'kelas',
                    'attendances' => function ($query) use ($selectedEkskulId, $tanggal) {
                        $query->where('extracurricular_id', $selectedEkskulId)
                            ->whereDate('tanggal', $tanggal);
                    }
                ])
                ->orderBy('nama')
                ->get()
            : collect();

        $totalSiswaWali = 0;
        $menungguValidasi = 0;
        $sudahDivalidasi = 0;
        $dataValidasi = collect();

        if ($isWaliKelas) {

            $totalSiswaWali = Student::whereHas('kelas', function ($query) use ($userId) {
                $query->where('wali_kelas_id', $userId);
            })->count();

            $menungguValidasi = Attendance::where('status_validasi', 'menunggu')
                ->whereHas('student.kelas', function ($query) use ($userId) {
                    $query->where('wali_kelas_id', $userId);
                })
                ->count();

            $sudahDivalidasi = Attendance::whereIn(
                'status_validasi',
                ['disetujui', 'ditolak']
            )
                ->whereHas('student.kelas', function ($query) use ($userId) {
                    $query->where('wali_kelas_id', $userId);
                })
                ->count();

            $dataValidasi = Attendance::with([
                'student.kelas',
                'extracurricular',
                'validatedBy'
            ])
                ->whereIn('status', ['tidak_hadir', 'sakit', 'izin'])
                ->whereHas('student.kelas', function ($query) use ($userId) {
                    $query->where('wali_kelas_id', $userId);
                })
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->paginate(10, ['*'], 'wali_page');
        }

        return view('guru.dashboard', compact(
            'isWaliKelas',
            'extracurriculars',
            'totalEkskul',
            'selectedEkskul',
            'selectedEkskulId',
            'students',
            'tanggal',
            'totalSiswaWali',
            'menungguValidasi',
            'sudahDivalidasi',
            'dataValidasi'
        ));
    }
}
