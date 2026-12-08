<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\UserRole;
use App\Models\Extracurricular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WaliKelasController extends Controller
{
    public function dashboard(Request $request)
    {
        $userId = Auth::id();

        $isWaliKelas = UserRole::where('user_id', $userId)
            ->where('role', 'wali_kelas')
            ->exists();

        if (!$isWaliKelas) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $totalSiswa = Student::whereHas('kelas', function ($query) use ($userId) {
            $query->where('wali_kelas_id', $userId);
        })->count();

        $absensiAnakWali = Attendance::whereHas('student.kelas', function ($query) use ($userId) {
            $query->where('wali_kelas_id', $userId);
        });

        $totalHadir = (clone $absensiAnakWali)
            ->where('status', 'hadir')->count();

        $totalIzin = (clone $absensiAnakWali)
            ->where('status', 'izin')->count();

        $totalSakit = (clone $absensiAnakWali)
            ->where('status', 'sakit')->count();

        $totalAlfa = (clone $absensiAnakWali)
            ->where('status', 'tidak_hadir')->count();

        $menungguValidasi = (clone $absensiAnakWali)
            ->where('status_validasi', 'menunggu')->count();

        $sudahDivalidasi = (clone $absensiAnakWali)
            ->whereIn('status_validasi', ['disetujui', 'ditolak'])
            ->count();

        $selectedEkskulId = $request->input('ekskul_id');
        $search = $request->input('search');

        $daftarEkskul = Extracurricular::whereHas('students', function ($query) use ($userId) {
            $query->whereHas('kelas', function ($kelasQuery) use ($userId) {
                $kelasQuery->where('wali_kelas_id', $userId);
            });
        })
            ->orderBy('nama_ekskul')
            ->get();

        $muridQuery = Student::with([
            'kelas',
            'extracurriculars' => function ($query) use ($selectedEkskulId) {
                if ($selectedEkskulId) {
                    $query->where('extracurriculars.id', $selectedEkskulId);
                }

                $query->with('guru');
            }
        ])
            ->whereHas('kelas', function ($query) use ($userId) {
                $query->where('wali_kelas_id', $userId);
            })
            ->whereHas('extracurriculars', function ($query) use ($selectedEkskulId) {
                if ($selectedEkskulId) {
                    $query->where('extracurriculars.id', $selectedEkskulId);
                }
            });

        if ($search) {
            $muridQuery->where(function ($query) use ($search) {
                $query->where('nis', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        $muridAktifEkskul = $muridQuery
            ->orderBy('nama')
            ->paginate(10, ['*'], 'murid_page')
            ->withQueryString();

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
            ->paginate(10, ['*'], 'validasi_page')
            ->withQueryString();

        return view('wali-kelas.dashboard', compact(
            'totalSiswa',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlfa',
            'menungguValidasi',
            'sudahDivalidasi',
            'daftarEkskul',
            'selectedEkskulId',
            'search',
            'muridAktifEkskul',
            'dataValidasi'
        ));
    }
}
