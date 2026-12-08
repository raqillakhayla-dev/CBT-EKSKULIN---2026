@extends('layouts.wali-kelas')

@section('page-title', 'Validasi Wali Kelas')

@php
    $menunggu = $attendances->getCollection()
        ->where('status_validasi', 'menunggu')->count();

    $tervalidasi = $attendances->getCollection()
        ->whereIn('status_validasi', ['disetujui', 'ditolak'])->count();
@endphp

@push('styles')
<style>
    .validasi-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .validasi-stat-item {
        min-width: 210px;
    }

    .validasi-banner {
        background-color: var(--ek-navy);
        color: #FFFFFF;
        border-radius: var(--ek-radius-lg);
        padding: 16px 20px;
        margin-bottom: 16px;
    }

    .validasi-form-wrap {
        min-width: 155px;
    }

    .validasi-form-wrap .form-select {
        min-height: 34px;
        font-size: 12.5px;
        margin-bottom: 8px;
    }
</style>
@endpush

@section('content')
<div class="ek-page">

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Antrean Validasi Kehadiran Ekskul</h2>
            <p class="ek-page-subtitle">Periksa laporan ketidakhadiran siswa dan tetapkan status sakit, izin, atau tolak sebelum direkap.</p>
        </div>
    </div>

    @include('layouts.partials.alerts')

    {{-- Kartu Statistik --}}
    <div class="validasi-stats">
        <div class="ek-stat-card validasi-stat-item">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Menunggu Konfirmasi</p>
                <span class="ek-stat-icon ek-stat-icon-warning">
                    <i class="fa-regular fa-clock"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $menunggu }}</h3>
            <div class="ek-stat-footer">Pada halaman ini</div>
        </div>

        <div class="ek-stat-card validasi-stat-item">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Tervalidasi</p>
                <span class="ek-stat-icon ek-stat-icon-success">
                    <i class="fa-regular fa-circle-check"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $tervalidasi }}</h3>
            <div class="ek-stat-footer">Pada halaman ini</div>
        </div>
    </div>

    {{-- Banner Informasi Antrean --}}
    <div class="validasi-banner">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="fw-bold mb-1">
                    <i class="fa-solid fa-filter me-2"></i>Daftar Antrean Validasi
                </div>
                <div class="small" style="color: rgba(255, 255, 255, 0.8);">
                    Menampilkan laporan ketidakhadiran seluruh ekstrakurikuler anak wali ({{ $attendances->count() }} dari {{ $attendances->total() }} data).
                </div>
            </div>

            <span class="ek-badge" style="background: #FFFFFF; color: var(--ek-navy); padding: 7px 14px;">
                {{ $attendances->total() }} Data Kehadiran
            </span>
        </div>
    </div>

    {{-- Tabel Validasi --}}
    <div class="ek-card ek-card-flush">
        <div class="ek-card-header ek-card-header-navy">
            <h5 class="mb-0 fs-6 fw-bold">
                <i class="fa-solid fa-clipboard-check me-2"></i>Daftar Antrean Validasi Kehadiran
            </h5>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Ekstrakurikuler</th>
                        <th>Sesi / Pembina</th>
                        <th>Status Awal</th>
                        <th>Status Final</th>
                        <th style="min-width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td>
                                <div class="fw-semibold" style="color: var(--ek-navy);">
                                    {{ $attendance->student->nama ?? '-' }}
                                </div>
                                <div class="small text-muted">
                                    NIS: {{ $attendance->student->nis ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="ek-badge ek-badge-navy">
                                    {{ $attendance->extracurricular->nama_ekskul ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="fw-semibold text-nowrap">
                                    {{ \Carbon\Carbon::parse($attendance->tanggal)->format('d M Y') }}
                                </div>
                                <div class="small text-muted">
                                    {{ $attendance->extracurricular->guru->name
                                        ?? $attendance->extracurricular->nama_pembina
                                        ?? '-' }}
                                </div>
                            </td>

                            <td>
                                @if ($attendance->status == 'sakit')
                                    <span class="ek-badge ek-badge-info">Sakit</span>
                                @elseif ($attendance->status == 'izin')
                                    <span class="ek-badge ek-badge-warning">Izin</span>
                                @else
                                    <span class="ek-badge ek-badge-danger">Tidak hadir</span>
                                @endif
                            </td>

                            <td>
                                @if ($attendance->status_validasi == 'menunggu')
                                    <span class="ek-badge ek-badge-warning">Menunggu</span>
                                @elseif ($attendance->status_validasi == 'disetujui')
                                    <span class="ek-badge ek-badge-success">Disetujui</span>
                                @else
                                    <span class="ek-badge ek-badge-danger">Ditolak</span>
                                @endif
                            </td>

                            <td>
                                <div class="validasi-form-wrap">
                                    <form action="{{ route('wali-kelas.validations.approve', $attendance->id) }}"
                                          method="POST"
                                          class="mb-2">
                                        @csrf

                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="">Pilih hasil</option>
                                            <option value="sakit" {{ $attendance->status == 'sakit' ? 'selected' : '' }}>
                                                Sakit
                                            </option>
                                            <option value="izin" {{ $attendance->status == 'izin' ? 'selected' : '' }}>
                                                Izin
                                            </option>
                                        </select>

                                        <button type="submit" class="ek-btn ek-btn-teal ek-btn-sm w-100">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Validasi</span>
                                        </button>
                                    </form>

                                    <form action="{{ route('wali-kelas.validations.reject', $attendance->id) }}"
                                          method="POST"
                                          data-confirm="Yakin ingin menolak validasi ketidakhadiran {{ $attendance->student->nama ?? 'siswa ini' }}?"
                                          data-confirm-title="Tolak Validasi"
                                          data-confirm-button="Ya, Tolak">
                                        @csrf

                                        <button type="submit" class="ek-btn ek-btn-outline-danger ek-btn-sm w-100">
                                            <i class="fa-solid fa-xmark"></i>
                                            <span>Tolak</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada laporan ketidakhadiran</div>
                                <div class="small">Laporan ketidakhadiran siswa anak wali akan muncul di sini.</div>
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
