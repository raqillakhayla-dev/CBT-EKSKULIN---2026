@extends('layouts.app')

@section('page-title', 'Rekap Kehadiran')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Rekap Kehadiran</h2>
            <p class="ek-page-subtitle">Kelola dan pantau data kehadiran siswa pada seluruh kegiatan ekstrakurikuler.</p>
        </div>

        <a href="{{ route('admin.attendances.create') }}" class="ek-btn ek-btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Absensi</span>
        </a>
    </div>

    {{-- Filter Status Validasi --}}
    <div class="ek-filter-box">
        <form action="{{ route('admin.attendances.index') }}" method="GET">
            <div class="row align-items-end g-3">
                <div class="col-md-5 col-lg-4">
                    <label for="status_validasi" class="form-label">Filter Status Validasi</label>
                    <select id="status_validasi" name="status_validasi" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status_validasi') == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="disetujui" {{ request('status_validasi') == 'disetujui' ? 'selected' : '' }}>
                            Disetujui
                        </option>
                        <option value="ditolak" {{ request('status_validasi') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-md-5 col-lg-4 d-flex gap-2">
                    <button type="submit" class="ek-btn ek-btn-primary">
                        <i class="fa-solid fa-filter"></i>
                        <span>Filter</span>
                    </button>

                    <a href="{{ route('admin.attendances.index') }}" class="ek-btn ek-btn-secondary">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Tabel Absensi --}}
    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <h3 class="ek-card-title">Data Kehadiran</h3>
            <span class="ek-badge ek-badge-navy">{{ $attendances->total() }} Data</span>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Ekstrakurikuler</th>
                        <th>Tanggal</th>
                        <th>Status Kehadiran</th>
                        <th>Status Validasi</th>
                        <th>Keterangan</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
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
                            <td class="text-nowrap">
                                {{ \Carbon\Carbon::parse($attendance->tanggal)->format('d-m-Y') }}
                            </td>
                            <td>
                                @if ($attendance->status === 'hadir')
                                    <span class="ek-badge ek-badge-success">Hadir</span>
                                @elseif ($attendance->status === 'izin')
                                    <span class="ek-badge ek-badge-warning">Izin</span>
                                @elseif ($attendance->status === 'sakit')
                                    <span class="ek-badge ek-badge-info">Sakit</span>
                                @else
                                    <span class="ek-badge ek-badge-danger">Tidak Hadir</span>
                                @endif
                            </td>
                            <td>
                                @if ($attendance->status_validasi === 'menunggu')
                                    <span class="ek-badge ek-badge-warning">Menunggu</span>
                                @elseif ($attendance->status_validasi === 'disetujui')
                                    <span class="ek-badge ek-badge-success">Disetujui</span>
                                @elseif ($attendance->status_validasi === 'ditolak')
                                    <span class="ek-badge ek-badge-danger">Ditolak</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="max-width: 240px; white-space: normal;">
                                {{ $attendance->keterangan ?? '-' }}
                            </td>
                            <td class="text-center">
                                <div class="ek-table-actions">
                                    <a href="{{ route('admin.attendances.edit', $attendance->id) }}"
                                       class="ek-btn ek-btn-teal ek-btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Ubah</span>
                                    </a>

                                    <form action="{{ route('admin.attendances.destroy', $attendance->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menghapus data absensi siswa {{ $attendance->student->nama ?? '' }}?"
                                          data-confirm-title="Hapus Data Absensi"
                                          data-confirm-button="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="ek-btn ek-btn-danger ek-btn-sm">
                                            <i class="fa-solid fa-trash-can"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada data absensi</div>
                                <div class="small">Data kehadiran ekstrakurikuler akan muncul di sini.</div>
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
