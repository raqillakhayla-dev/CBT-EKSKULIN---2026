@extends('layouts.guru')

@section('page-title', 'Absensi Guru Ekskul')

@php
    $totalPeserta = $students->count();

    $totalHadir = $students->filter(function ($student) {
        return $student->attendances->first()?->status === 'hadir';
    })->count();

    $totalTidakHadir = $students->filter(function ($student) {
        return $student->attendances->first()?->status === 'tidak_hadir';
    })->count();

    $totalBelumAbsen = $students->filter(function ($student) {
        return !$student->attendances->first();
    })->count();

    $availableClasses = $students
        ->pluck('kelas.nama_kelas')
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

@push('styles')
<style>
    .guru-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 20px;
    }

    .guru-procedure {
        background-color: var(--ek-navy);
        color: #FFFFFF;
        border-radius: var(--ek-radius-lg);
        padding: 18px 22px;
        margin-bottom: 22px;
        box-shadow: var(--ek-shadow-sm);
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .guru-procedure-icon {
        width: 34px;
        height: 34px;
        border-radius: var(--ek-radius-md);
        background-color: rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .guru-procedure h6 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #FFFFFF;
    }

    .guru-procedure p {
        font-size: 12.5px;
        line-height: 1.6;
        margin: 0;
        color: rgba(255, 255, 255, 0.85);
    }

    .guru-filter-section {
        padding: 18px 20px;
        border-bottom: 1px solid var(--ek-border);
        background-color: #FFFFFF;
    }

    .guru-action-wrap {
        min-width: 175px;
    }

    .guru-action-wrap .form-select {
        min-height: 34px;
        font-size: 12.5px;
        margin-bottom: 8px;
    }

    .guru-btn-hadir {
        background-color: #1F9D63;
        border: 1px solid #1B8A57;
        color: #FFFFFF;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: var(--ek-radius-sm);
        padding: 6px 12px;
        min-height: 33px;
        transition: background-color 0.15s ease;
    }

    .guru-btn-hadir:hover {
        background-color: #188251;
        color: #FFFFFF;
    }

    .guru-btn-absen {
        background-color: var(--ek-danger);
        border: 1px solid var(--ek-danger);
        color: #FFFFFF;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: var(--ek-radius-sm);
        padding: 6px 12px;
        min-height: 33px;
        transition: background-color 0.15s ease;
    }

    .guru-btn-absen:hover {
        background-color: var(--ek-danger-hover);
        color: #FFFFFF;
    }

    @media (max-width: 991.98px) {
        .guru-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .guru-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="ek-page">

    {{-- Header Halaman --}}
    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Absensi Ekstrakurikuler</h2>
            <p class="ek-page-subtitle">Selamat datang, {{ Auth::user()->name }}. Catat kehadiran siswa sesuai jadwal pertemuan.</p>
        </div>

        <span class="ek-badge ek-badge-navy" style="padding: 8px 14px; font-size: 12.5px;">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>{{ $selectedEkskul->nama_ekskul ?? 'Belum ada ekskul' }}</span>
        </span>
    </div>

    @include('layouts.partials.alerts')

    {{-- Statistik Kehadiran --}}
    <div class="guru-stats">
        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Total Murid Peserta</p>
                    <span class="ek-stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalPeserta }}</h3>
            </div>
            <div class="ek-stat-footer">
                {{ $selectedEkskul->nama_ekskul ?? 'Belum ada ekskul dipilih' }}
            </div>
        </div>

        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Hadir</p>
                    <span class="ek-stat-icon ek-stat-icon-success">
                        <i class="fa-regular fa-circle-check"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalHadir }}</h3>
            </div>
            <div class="ek-stat-footer">
                Tercatat hadir pada {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}
            </div>
        </div>

        <div class="ek-stat-card">
            <div>
                <div class="ek-stat-top">
                    <p class="ek-stat-label">Tidak Hadir (ke Wali Kelas)</p>
                    <span class="ek-stat-icon ek-stat-icon-danger">
                        <i class="fa-solid fa-user-xmark"></i>
                    </span>
                </div>
                <h3 class="ek-stat-value">{{ $totalTidakHadir }}</h3>
            </div>
            <div class="ek-stat-footer">
                {{ $totalBelumAbsen }} murid belum diabsen
            </div>
        </div>
    </div>

    {{-- Informasi Prosedur Absensi --}}
    <div class="guru-procedure">
        <span class="guru-procedure-icon">
            <i class="fa-solid fa-circle-info"></i>
        </span>

        <div>
            <h6>Prosedur Sinkronisasi &amp; Alur Validasi Antrean Wali Kelas</h6>
            <p>
                Guru Pembina Ekskul berwenang mencatat presensi fisik lapangan: <strong>Hadir</strong> atau <strong>Tidak Hadir</strong>.
                Siswa dengan status <strong>Tidak Hadir</strong> akan diteruskan ke antrean validasi masing-masing Wali Kelas
                untuk penetapan status resmi (Sakit, Izin, atau Ditolak/Alpa) sebelum masuk ke rekap kehadiran.
            </p>
        </div>
    </div>

    {{-- Filter & Tabel Absensi --}}
    <div class="ek-card ek-card-flush">
        <div class="guru-filter-section">
            <form action="{{ route('guru.dashboard') }}" method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-6 col-lg-3">
                        <label for="extracurricular_id" class="form-label">Ekstrakurikuler</label>
                        <select id="extracurricular_id" name="extracurricular_id" class="form-select" required>
                            @forelse ($extracurriculars as $extracurricular)
                                <option value="{{ $extracurricular->id }}"
                                    {{ $selectedEkskulId == $extracurricular->id ? 'selected' : '' }}>
                                    {{ $extracurricular->nama_ekskul }}
                                </option>
                            @empty
                                <option value="">Belum ada ekstrakurikuler</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="tanggal" class="form-label">Tanggal Pertemuan</label>
                        <input type="date"
                               id="tanggal"
                               name="tanggal"
                               class="form-control"
                               value="{{ $tanggal }}"
                               required>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <label for="filterGuruClass" class="form-label">Filter Kelas</label>
                        <select id="filterGuruClass" class="form-select">
                            <option value="">Semua Kelas</option>
                            @foreach ($availableClasses as $className)
                                <option value="{{ strtolower($className) }}">{{ $className }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5 col-lg-2">
                        <label for="searchGuruStudent" class="form-label">Cari NIS / Nama</label>
                        <input type="text"
                               id="searchGuruStudent"
                               class="form-control"
                               placeholder="Ketik NIS / nama...">
                    </div>

                    <div class="col-md-3 col-lg-2">
                        <button type="submit" class="ek-btn ek-btn-primary w-100">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Tampilkan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Status Awal</th>
                        <th>Status Validasi</th>
                        <th style="min-width: 190px;">Aksi</th>
                    </tr>
                </thead>

                <tbody id="guruStudentTable">
                    @forelse ($students as $student)
                        @php
                            $attendance = $student->attendances->first();
                            $waliKelas = $student->kelas?->waliKelas?->name ?? '-';
                            $className = $student->kelas->nama_kelas ?? '-';
                        @endphp

                        <tr class="guru-student-row" data-kelas="{{ strtolower($className) }}">
                            <td class="fw-semibold text-nowrap">{{ $student->nis }}</td>

                            <td>
                                <div class="fw-semibold" style="color: var(--ek-navy); min-width: 140px;">
                                    {{ $student->nama }}
                                </div>
                            </td>

                            <td>
                                <span class="ek-badge ek-badge-navy">{{ $className }}</span>
                            </td>

                            <td style="min-width: 120px;">{{ $waliKelas }}</td>

                            {{-- Status Awal --}}
                            <td>
                                @if ($attendance)
                                    @if ($attendance->status == 'hadir')
                                        <span class="ek-badge ek-badge-success">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Hadir</span>
                                        </span>
                                    @elseif ($attendance->status == 'sakit')
                                        <span class="ek-badge ek-badge-info">Sakit</span>
                                    @elseif ($attendance->status == 'izin')
                                        <span class="ek-badge ek-badge-warning">Izin</span>
                                    @else
                                        <span class="ek-badge ek-badge-danger">
                                            <i class="fa-solid fa-xmark"></i>
                                            <span>Tidak hadir</span>
                                        </span>
                                    @endif
                                @else
                                    <span class="ek-badge ek-badge-neutral">Belum diabsen</span>
                                @endif
                            </td>

                            {{-- Status Validasi --}}
                            <td>
                                @if ($attendance)
                                    @if ($attendance->status_validasi == 'menunggu')
                                        <span class="ek-badge ek-badge-warning">Menunggu</span>
                                    @elseif ($attendance->status_validasi == 'disetujui')
                                        <span class="ek-badge ek-badge-success">Disetujui</span>
                                    @else
                                        <span class="ek-badge ek-badge-danger">Ditolak</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="guru-action-wrap">
                                    @if (!$attendance)
                                        <form action="{{ route('guru.attendance.store') }}" method="POST">
                                            @csrf

                                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                                            <input type="hidden" name="extracurricular_id" value="{{ $selectedEkskulId }}">
                                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                                            @if ($student->kelas && (int) $student->kelas->wali_kelas_id === (int) Auth::id())
                                                <select name="hasil_validasi" class="form-select form-select-sm">
                                                    <option value="">Menunggu validasi</option>
                                                    <option value="sakit">Sakit</option>
                                                    <option value="izin">Izin</option>
                                                    <option value="ditolak">Ditolak</option>
                                                </select>
                                            @endif

                                            <div class="d-flex gap-2">
                                                <button type="submit"
                                                        name="status"
                                                        value="hadir"
                                                        class="guru-btn-hadir flex-fill">
                                                    <i class="fa-solid fa-check me-1"></i>Hadir
                                                </button>

                                                <button type="submit"
                                                        name="status"
                                                        value="tidak_hadir"
                                                        class="guru-btn-absen flex-fill">
                                                    <i class="fa-solid fa-xmark me-1"></i>Tidak hadir
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <span class="text-muted small d-block mb-1">
                                            <i class="fa-regular fa-circle-check me-1"></i>Absensi sudah tercatat
                                        </span>

                                        @if (
                                            $student->kelas &&
                                            (int) $student->kelas->wali_kelas_id === (int) Auth::id() &&
                                            $attendance->status !== 'hadir'
                                        )
                                            <form action="{{ route('guru.attendance.validate', $attendance->id) }}" method="POST" class="mt-2">
                                                @csrf

                                                <select name="status" class="form-select form-select-sm" required>
                                                    <option value="">Pilih hasil validasi</option>
                                                    <option value="sakit" {{ $attendance->status == 'sakit' ? 'selected' : '' }}>
                                                        Sakit
                                                    </option>
                                                    <option value="izin" {{ $attendance->status == 'izin' ? 'selected' : '' }}>
                                                        Izin
                                                    </option>
                                                    <option value="ditolak">Ditolak</option>
                                                </select>

                                                <button type="submit" class="ek-btn ek-btn-teal ek-btn-sm w-100">
                                                    Simpan perubahan
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                @if ($extracurriculars->isEmpty())
                                    <div class="fw-semibold mb-1">Belum ada ekstrakurikuler yang ditugaskan</div>
                                    <div class="small">Hubungi admin sekolah untuk penugasan ekstrakurikuler.</div>
                                @else
                                    <div class="fw-semibold mb-1">Belum ada siswa terdaftar</div>
                                    <div class="small">Belum ada siswa yang terdaftar pada ekstrakurikuler ini.</div>
                                @endif
                            </td>
                        </tr>
                    @endforelse

                    <tr id="guruNoSearchResult" style="display: none;">
                        <td colspan="7" class="ek-empty-state">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <div class="fw-semibold mb-1">Siswa tidak ditemukan</div>
                            <div class="small">Coba ubah kata kunci pencarian atau pilihan filter kelas.</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="px-3 py-3 border-top bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Catatan: Absensi hanya dapat dicatat satu kali untuk setiap siswa pada tanggal dan ekstrakurikuler yang sama.
            </small>
            <small class="text-muted fw-semibold" id="guruVisibleCount">
                Menampilkan {{ $totalPeserta }} peserta
            </small>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var searchInput = document.getElementById('searchGuruStudent');
        var classFilter = document.getElementById('filterGuruClass');
        var rows = document.querySelectorAll('.guru-student-row');
        var noResult = document.getElementById('guruNoSearchResult');
        var countLabel = document.getElementById('guruVisibleCount');

        function applyFilter() {
            var keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
            var selectedClass = classFilter ? classFilter.value.toLowerCase().trim() : '';
            var visibleCount = 0;

            rows.forEach(function (row) {
                var rowText = row.innerText.toLowerCase();
                var rowClass = (row.getAttribute('data-kelas') || '').toLowerCase();
                var matchKeyword = !keyword || rowText.includes(keyword);
                var matchClass = !selectedClass || rowClass === selectedClass;
                var match = matchKeyword && matchClass;

                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            if (noResult) {
                noResult.style.display = (visibleCount === 0 && rows.length > 0) ? '' : 'none';
            }

            if (countLabel) {
                countLabel.textContent = 'Menampilkan ' + visibleCount + ' peserta';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilter);
        }
        if (classFilter) {
            classFilter.addEventListener('change', applyFilter);
        }
    });
</script>
@endsection
