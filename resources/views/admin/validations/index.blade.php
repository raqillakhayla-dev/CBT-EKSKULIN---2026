@extends('layouts.app')

@section('page-title', 'Validasi Kehadiran')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Validasi Kehadiran</h2>
            <p class="ek-page-subtitle">Daftar kehadiran siswa yang sedang menunggu validasi.</p>
        </div>
    </div>

    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <h3 class="ek-card-title">Daftar Kehadiran Menunggu Validasi</h3>
            <span class="ek-badge ek-badge-warning">{{ $attendances->total() }} Menunggu</span>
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
                        <th>Keterangan</th>
                        <th class="text-center" style="width: 210px;">Aksi</th>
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
                            <td style="max-width: 240px; white-space: normal;">
                                {{ $attendance->keterangan ?? '-' }}
                            </td>
                            <td class="text-center">
                                <div class="ek-table-actions">
                                    <form action="{{ route('admin.validations.approve', $attendance->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="ek-btn ek-btn-teal ek-btn-sm">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Setujui</span>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.validations.reject', $attendance->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menolak validasi kehadiran siswa {{ $attendance->student->nama ?? '' }}?"
                                          data-confirm-title="Tolak Validasi"
                                          data-confirm-button="Ya, Tolak">
                                        @csrf
                                        <button type="submit" class="ek-btn ek-btn-danger ek-btn-sm">
                                            <i class="fa-solid fa-xmark"></i>
                                            <span>Tolak</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ek-empty-state">
                                <i class="fa-regular fa-circle-check"></i>
                                <div class="fw-semibold mb-1">Tidak ada antrean validasi</div>
                                <div class="small">Semua data kehadiran telah divalidasi.</div>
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
