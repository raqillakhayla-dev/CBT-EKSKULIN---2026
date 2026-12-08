@extends('layouts.wali-kelas')

@section('page-title', 'Dashboard Wali Kelas')

@push('styles')
<style>
    .wali-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 1199.98px) {
        .wali-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .wali-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .wali-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="ek-page">

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Dashboard Wali Kelas</h2>
            <p class="ek-page-subtitle">Ringkasan siswa dan rekap kehadiran ekstrakurikuler anak wali Anda.</p>
        </div>

        <a href="{{ route('wali-kelas.validations.index') }}" class="ek-btn ek-btn-teal">
            <i class="fa-solid fa-clipboard-check"></i>
            <span>Buka Antrean Validasi</span>
        </a>
    </div>

    @include('layouts.partials.alerts')

    {{-- Statistik Anak Wali --}}
    <div class="wali-stats">
        <div class="ek-stat-card">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Total Murid</p>
                <span class="ek-stat-icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $totalSiswa }}</h3>
        </div>

        <div class="ek-stat-card">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Total Izin</p>
                <span class="ek-stat-icon ek-stat-icon-warning">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $totalIzin }}</h3>
        </div>

        <div class="ek-stat-card">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Total Sakit</p>
                <span class="ek-stat-icon ek-stat-icon-teal">
                    <i class="fa-solid fa-notes-medical"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $totalSakit }}</h3>
        </div>

        <div class="ek-stat-card">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Total Alfa</p>
                <span class="ek-stat-icon ek-stat-icon-danger">
                    <i class="fa-solid fa-user-xmark"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $totalAlfa }}</h3>
        </div>

        <div class="ek-stat-card">
            <div class="ek-stat-top">
                <p class="ek-stat-label">Total Hadir</p>
                <span class="ek-stat-icon ek-stat-icon-success">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <h3 class="ek-stat-value">{{ $totalHadir }}</h3>
        </div>
    </div>

    {{-- Daftar Murid Aktif Ekstrakurikuler --}}
    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <div>
                <h3 class="ek-card-title">Murid Kelas Aktif Ekstrakurikuler</h3>
                <p class="ek-page-subtitle mt-1">Daftar siswa anak wali yang terdaftar mengikuti ekstrakurikuler.</p>
            </div>

            <span class="ek-badge ek-badge-navy">
                <i class="fa-solid fa-users"></i>
                <span>Data Anak Wali</span>
            </span>
        </div>

        {{-- Filter & Search --}}
        <div class="p-3 border-bottom bg-white">
            <form action="{{ route('wali-kelas.dashboard') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-lg-4 col-md-5">
                    <select name="ekskul_id" class="form-select" aria-label="Filter Ekstrakurikuler">
                        <option value="">Semua Ekstrakurikuler</option>
                        @foreach ($daftarEkskul as $ekskul)
                            <option value="{{ $ekskul->id }}"
                                {{ $selectedEkskulId == $ekskul->id ? 'selected' : '' }}>
                                {{ $ekskul->nama_ekskul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-5 col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Cari NIS atau nama siswa...">
                </div>

                <div class="col-lg-3 col-md-3 d-flex gap-2">
                    <button type="submit" class="ek-btn ek-btn-primary flex-fill">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Cari</span>
                    </button>

                    <a href="{{ route('wali-kelas.dashboard') }}" class="ek-btn ek-btn-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Tabel Murid --}}
        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Ekstrakurikuler</th>
                        <th>Jadwal</th>
                        <th>Guru Ekskul</th>
                    </tr>
                </thead>

                <tbody>
                    @php $nomorMurid = $muridAktifEkskul->firstItem() ?? 1; @endphp

                    @forelse ($muridAktifEkskul as $student)
                        @foreach ($student->extracurriculars as $ekskul)
                            <tr>
                                <td>{{ $nomorMurid++ }}</td>
                                <td class="fw-semibold text-nowrap">{{ $student->nis }}</td>
                                <td class="fw-semibold" style="color: var(--ek-navy);">{{ $student->nama }}</td>
                                <td>
                                    <span class="ek-badge ek-badge-navy">{{ $student->kelas->nama_kelas ?? '-' }}</span>
                                </td>
                                <td>{{ $ekskul->nama_ekskul }}</td>
                                <td>
                                    <span class="ek-badge ek-badge-info">
                                        {{ $ekskul->hari ?? 'Belum diatur' }}
                                    </span>
                                </td>
                                <td>{{ $ekskul->guru->name ?? $ekskul->nama_pembina ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="7" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada data murid</div>
                                <div class="small">Belum ada murid anak wali yang mengikuti ekstrakurikuler.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($muridAktifEkskul->hasPages())
            <div class="ek-pagination-wrap">
                {{ $muridAktifEkskul->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
