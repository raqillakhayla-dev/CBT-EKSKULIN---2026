@extends('layouts.app')

@section('page-title', 'Kelola Siswa')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    {{-- Header, Filter Angkatan & Tombol Tambah Data --}}
    <div class="ek-toolbar">
        <div>
            <h2 class="ek-page-title">Kelola Siswa</h2>
            <p class="ek-page-subtitle">Daftar seluruh siswa beserta kelas, wali kelas, dan keanggotaan ekstrakurikuler.</p>
        </div>

        <div class="ek-toolbar-actions">
            <form action="{{ route('admin.students.index') }}" method="GET" data-no-loading>
                <div class="d-flex align-items-center gap-2">
                    <select name="angkatan" class="form-select" style="min-width: 210px;" onchange="this.form.submit()" aria-label="Filter Angkatan">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatans as $angkatan)
                            <option value="{{ $angkatan->angkatan }}"
                                {{ request('angkatan') == $angkatan->angkatan ? 'selected' : '' }}>
                                Angkatan {{ $angkatan->angkatan }}
                            </option>
                        @endforeach
                    </select>

                    @if (request('angkatan'))
                        <a href="{{ route('admin.students.index') }}" class="ek-btn ek-btn-secondary" title="Reset filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>

            <a href="{{ route('admin.students.create') }}" class="ek-btn ek-btn-primary">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Data</span>
            </a>
        </div>
    </div>

    {{-- Tabel Data Siswa dalam Card Putih --}}
    <div class="ek-card ek-card-flush">
        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td class="fw-semibold">{{ $student->nis }}</td>
                            <td class="fw-semibold" style="color: var(--ek-navy);">{{ $student->nama }}</td>
                            <td>
                                @if ($student->kelas)
                                    <span class="ek-badge ek-badge-navy">{{ $student->kelas->nama_kelas }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $student->kelas?->waliKelas?->name ?? '-' }}</td>
                            <td class="text-center">
                                <div class="ek-table-actions">
                                    <a href="{{ route('admin.students.edit', $student->id) }}"
                                       class="ek-btn ek-btn-teal ek-btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Ubah</span>
                                    </a>

                                    <form action="{{ route('admin.students.destroy', $student->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menghapus data siswa {{ $student->nama }}?"
                                          data-confirm-title="Hapus Data Siswa"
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
                            <td colspan="5" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada data siswa</div>
                                <div class="small">Silakan tambah data siswa baru atau ubah filter angkatan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="ek-pagination-wrap">
                {{ $students->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
