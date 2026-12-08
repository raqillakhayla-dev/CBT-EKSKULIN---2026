@extends('layouts.app')

@section('page-title', 'Kelola Kelas')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Kelola Kelas</h2>
            <p class="ek-page-subtitle">Kelola data kelas, angkatan, dan penugasan wali kelas.</p>
        </div>

        <a href="{{ route('admin.classes.create') }}" class="ek-btn ek-btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Data</span>
        </a>
    </div>

    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <h3 class="ek-card-title">Daftar Kelas</h3>
            <span class="ek-badge ek-badge-navy">{{ $classes->total() }} Kelas</span>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Kelas</th>
                        <th>Angkatan</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($classes as $class)
                        <tr>
                            <td>{{ $classes->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold" style="color: var(--ek-navy);">{{ $class->nama_kelas }}</td>
                            <td>
                                <span class="ek-badge ek-badge-info">Angkatan {{ $class->angkatan }}</span>
                            </td>
                            <td>{{ $class->waliKelas?->name ?? '-' }}</td>
                            <td>
                                <span class="ek-badge ek-badge-neutral">{{ $class->students_count }} Siswa</span>
                            </td>
                            <td class="text-center">
                                <div class="ek-table-actions">
                                    <a href="{{ route('admin.classes.edit', $class->id) }}"
                                       class="ek-btn ek-btn-teal ek-btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Ubah</span>
                                    </a>

                                    <form action="{{ route('admin.classes.destroy', $class->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menghapus kelas {{ $class->nama_kelas }}?"
                                          data-confirm-title="Hapus Data Kelas"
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
                            <td colspan="6" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada data kelas</div>
                                <div class="small">Tambahkan kelas baru menggunakan tombol Tambah Data di atas.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($classes->hasPages())
            <div class="ek-pagination-wrap">
                {{ $classes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
