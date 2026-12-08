@extends('layouts.app')

@section('page-title', 'Kelola Ekstrakurikuler')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Kelola Ekstrakurikuler</h2>
            <p class="ek-page-subtitle">Kelola daftar kegiatan ekstrakurikuler, pembina, dan jadwal hari pelaksanaan.</p>
        </div>

        <a href="{{ route('admin.extracurriculars.create') }}" class="ek-btn ek-btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Ekstrakurikuler</span>
        </a>
    </div>

    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <h3 class="ek-card-title">Daftar Ekstrakurikuler</h3>
            <span class="ek-badge ek-badge-navy">{{ $extracurriculars->total() }} Ekskul</span>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Nama Pembina</th>
                        <th>Deskripsi</th>
                        <th>Hari Kegiatan</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($extracurriculars as $extracurricular)
                        <tr>
                            <td>{{ $extracurriculars->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold" style="color: var(--ek-navy);">
                                {{ $extracurricular->nama_ekskul }}
                            </td>
                            <td>{{ $extracurricular->nama_pembina }}</td>
                            <td style="max-width: 280px; white-space: normal;">
                                {{ $extracurricular->deskripsi ?? '-' }}
                            </td>
                            <td>
                                @if ($extracurricular->hari)
                                    <span class="ek-badge ek-badge-info">
                                        <i class="fa-regular fa-calendar"></i>
                                        <span>{{ $extracurricular->hari }}</span>
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="ek-table-actions">
                                    <a href="{{ route('admin.extracurriculars.edit', $extracurricular->id) }}"
                                       class="ek-btn ek-btn-teal ek-btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Ubah</span>
                                    </a>

                                    <form action="{{ route('admin.extracurriculars.destroy', $extracurricular->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menghapus ekstrakurikuler {{ $extracurricular->nama_ekskul }}?"
                                          data-confirm-title="Hapus Ekstrakurikuler"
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
                                <div class="fw-semibold mb-1">Belum ada data ekstrakurikuler</div>
                                <div class="small">Tambahkan data ekstrakurikuler baru untuk memulai.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($extracurriculars->hasPages())
            <div class="ek-pagination-wrap">
                {{ $extracurriculars->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
