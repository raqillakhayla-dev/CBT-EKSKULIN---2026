<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceHistoryExport;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttendanceHistoryExportController extends Controller
{
    public function export(Request $request): BinaryFileResponse
    {
        $isAdmin = UserRole::where('user_id', Auth::id())
            ->where('role', 'admin')
            ->exists();

        if (!$isAdmin) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $statusValidasi = trim((string) $request->query('status_validasi', ''));

        return Excel::download(
            new AttendanceHistoryExport($search, $status, $statusValidasi),
            'Riwayat_Kehadiran_Ekskulin.xlsx'
        );
    }
}

