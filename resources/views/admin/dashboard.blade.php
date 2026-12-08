@extends('layouts.app')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="ek-page">

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}</h2>
            <p class="ek-page-subtitle">Ringkasan data siswa, pembina, ekstrakurikuler, dan absensi di Ekskulin.</p>
        </div>

        <a href="{{ route('admin.students.create') }}" class="ek-btn ek-btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Siswa</span>
        </a>
    </div>

    @include('layouts.partials.alerts')

    {{-- Kartu Statistik Utama --}}
    <div class="ek-stat-grid mb-4">
        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Total Siswa</p>
                    <span class="ek-stat-icon">
                        <i class="fa-solid fa-user-graduate"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalSiswa }}</h3>
            </div>
            <div class="ek-stat-footer">
                <a href="{{ route('admin.students.index') }}" class="ek-stat-link">
                    <span>Kelola data siswa</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Total Guru</p>
                    <span class="ek-stat-icon ek-stat-icon-teal">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalGuru }}</h3>
            </div>
            <div class="ek-stat-footer">
                <a href="{{ route('admin.users.index') }}" class="ek-stat-link">
                    <span>Lihat pengguna &amp; role</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Total Ekstrakurikuler</p>
                    <span class="ek-stat-icon ek-stat-icon-warning">
                        <i class="fa-solid fa-trophy"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalEkskul }}</h3>
            </div>
            <div class="ek-stat-footer">
                <a href="{{ route('admin.extracurriculars.index') }}" class="ek-stat-link">
                    <span>Kelola ekstrakurikuler</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Total Kehadiran</p>
                    <span class="ek-stat-icon ek-stat-icon-success">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalKehadiran }}</h3>
            </div>
            <div class="ek-stat-footer">
                <a href="{{ route('admin.attendances.index') }}" class="ek-stat-link">
                    <span>Buka rekap kehadiran</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Pintasan Pengelolaan Data --}}
    <div class="ek-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h3 class="ek-card-title">Pintasan Pengelolaan</h3>
                <p class="ek-page-subtitle mt-1">Akses cepat ke modul utama sistem informasi ekstrakurikuler.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.students.index') }}" class="ek-btn ek-btn-secondary w-100 justify-content-start">
                    <i class="fa-solid fa-user-graduate text-primary"></i>
                    <span>Kelola Siswa</span>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.classes.index') }}" class="ek-btn ek-btn-secondary w-100 justify-content-start">
                    <i class="fa-solid fa-chalkboard text-primary"></i>
                    <span>Kelola Kelas</span>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.attendances.index') }}" class="ek-btn ek-btn-secondary w-100 justify-content-start">
                    <i class="fa-solid fa-clipboard-check text-success"></i>
                    <span>Rekap Kehadiran</span>
                </a>
            </div>
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('admin.validations.history') }}" class="ek-btn ek-btn-secondary w-100 justify-content-start">
                    <i class="fa-solid fa-clock-rotate-left text-secondary"></i>
                    <span>Riwayat Kehadiran</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
