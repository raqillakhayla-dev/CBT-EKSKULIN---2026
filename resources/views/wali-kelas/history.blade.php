@extends('layouts.wali-kelas')

@section('page-title', 'Riwayat Validasi')

@section('content')
<div class="ek-page">

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Riwayat Validasi</h2>
            <p class="ek-page-subtitle">Daftar kehadiran siswa anak wali yang telah selesai divalidasi.</p>
        </div>
    </div>

    @include('layouts.partials.alerts')

    <div class="ek-card ek-card-flush">
        <div class="ek-card-header ek-card-header-navy">
            <div>
                <h5 class="mb-0 fs-6 fw-bold">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Daftar Riwayat Validasi
                </h5>
                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.78);">
                    Data validasi kehadiran ekstrakurikuler
                </div>
            </div>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Ekstrakurikuler</th>
                        <th>Tanggal Kehadiran</th>
                        <th>Hasil Validasi</th>
                        <th>Tanggal Validasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td>{{ $attendances->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold" style="color: var(--ek-navy);">
                                {{ $attendance->student->nama ?? '-' }}
                            </td>
                            <td>
                                <span class="ek-badge ek-badge-navy">
                                    {{ $attendance->extracurricular->nama_ekskul ?? '-' }}
                                </span>
                            </td>
                            <td class="text-nowrap text-muted">
                                {{ \Carbon\Carbon::parse($attendance->tanggal)->format('d-m-Y') }}
                            </td>
                            <td>
                                @if ($attendance->status_validasi == 'disetujui')
                                    <span class="ek-badge ek-badge-success">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <span>Disetujui</span>
                                    </span>
                                @else
                                    <span class="ek-badge ek-badge-danger">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        <span>Ditolak</span>
                                    </span>
                                @endif
                            </td>
                            <td class="text-nowrap text-muted">
                                {{ $attendance->validated_at
                                    ? \Carbon\Carbon::parse($attendance->validated_at)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada riwayat validasi</div>
                                <div class="small">Data validasi yang sudah selesai akan muncul di sini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($attendances->hasPages())
            <div class="ek-pagination-wrap">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
