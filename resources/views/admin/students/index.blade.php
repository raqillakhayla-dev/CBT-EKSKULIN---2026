@extends('layouts.app')

@section('page-title', 'Kelola Siswa')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
<style>
    .ek-dt-card .dt-container > .row:first-child {
        padding: 16px 22px;
        margin: 0;
        border-bottom: 1px solid var(--ek-border);
        background-color: #FAFDFE;
        align-items: center;
        row-gap: 12px;
    }

    .ek-dt-card .dt-container > .row:last-child {
        padding: 16px 22px;
        margin: 0;
        border-top: 1px solid var(--ek-border);
        background-color: #FFFFFF;
        align-items: center;
        row-gap: 12px;
    }

    .ek-dt-card .dt-length,
    .ek-dt-card .dt-search {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--ek-text-muted);
    }

    .ek-dt-card .dt-length select.form-select {
        width: auto;
        min-width: 72px;
        min-height: 36px;
        padding: 4px 28px 4px 10px;
        font-size: 13px;
        border: 1px solid var(--ek-border-strong);
        border-radius: var(--ek-radius-sm);
        color: var(--ek-navy);
    }

    .ek-dt-card .dt-search input.form-control {
        min-width: 220px;
        min-height: 36px;
        font-size: 13px;
        border: 1px solid var(--ek-border-strong);
        border-radius: var(--ek-radius-md);
    }

    .ek-dt-card .dt-info {
        font-size: 13px;
        color: var(--ek-text-muted);
        padding-top: 0;
    }

    .ek-dt-card .dt-paging .pagination {
        margin: 0;
        gap: 4px;
    }

    .ek-dt-card .dt-paging .page-item .page-link {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: var(--ek-navy);
        border: 1px solid var(--ek-border-strong);
        border-radius: var(--ek-radius-sm);
    }

    .ek-dt-card .dt-paging .page-item .page-link:hover {
        background-color: var(--ek-navy-soft);
        border-color: var(--ek-navy);
    }

    .ek-dt-card .dt-paging .page-item.active .page-link {
        background-color: var(--ek-navy);
        border-color: var(--ek-navy);
        color: #FFFFFF;
    }

    .ek-dt-card .dt-paging .page-item.disabled .page-link {
        background-color: #F8FAFC;
        border-color: var(--ek-border);
        color: #A0B0C0;
    }

    .ek-dt-card table.dataTable {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    .ek-import-error-list {
        max-height: 210px;
        overflow-y: auto;
        margin-bottom: 0;
        padding-left: 18px;
        font-size: 13px;
    }

    .ek-template-box {
        background-color: #F4F9FD;
        border: 1px solid var(--ek-border);
        border-radius: var(--ek-radius-md);
        padding: 14px 16px;
    }

    @media (max-width: 575.98px) {
        .ek-dt-card .dt-search input.form-control {
            min-width: 0;
            width: 100%;
        }

        .ek-dt-card .dt-container > .row:first-child,
        .ek-dt-card .dt-container > .row:last-child {
            padding: 14px 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    {{-- Laporan detail baris gagal saat import Excel --}}
    @if (session('import_errors'))
        <div class="alert alert-danger alert-dismissible fade show ek-alert" role="alert">
            <i class="fa-solid fa-triangle-exclamation mt-1"></i>
            <div class="flex-grow-1">
                <strong class="d-block mb-1">Detail baris yang gagal diimpor ({{ count(session('import_errors')) }} masalah):</strong>
                <ul class="ek-import-error-list">
                    @foreach (session('import_errors') as $importError)
                        <li>{{ $importError }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Header, Filter Angkatan & Tombol Aksi --}}
    <div class="ek-toolbar">
        <div>
            <h2 class="ek-page-title">Kelola Siswa</h2>
            <p class="ek-page-subtitle">Daftar seluruh siswa beserta kelas, wali kelas, dan keanggotaan ekstrakurikuler.</p>
        </div>

        <div class="ek-toolbar-actions">
            <div class="d-flex align-items-center gap-2">
                <div style="min-width: 200px;">
                    <select id="filterAngkatan" name="angkatan" class="form-select" aria-label="Filter Angkatan">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatans as $angkatan)
                            <option value="{{ $angkatan->angkatan }}"
                                {{ request('angkatan') == $angkatan->angkatan ? 'selected' : '' }}>
                                Angkatan {{ $angkatan->angkatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="button"
                        id="resetAngkatanBtn"
                        class="ek-btn ek-btn-secondary {{ request('angkatan') ? '' : 'd-none' }}"
                        title="Reset filter angkatan">
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>

            <button type="button"
                    class="ek-btn ek-btn-teal"
                    data-bs-toggle="modal"
                    data-bs-target="#importStudentsModal">
                <i class="fa-solid fa-file-import"></i>
                <span>Import Excel</span>
            </button>

            <a href="{{ route('admin.students.create') }}" class="ek-btn ek-btn-primary">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Data</span>
            </a>
        </div>
    </div>

    {{-- Tabel Data Siswa (Yajra DataTables Server-Side) dalam Card Putih --}}
    <div class="ek-card ek-card-flush ek-dt-card">
        <div class="ek-table-wrap">
            <table id="studentsTable" class="table ek-table align-middle w-100">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th class="text-center" style="width: 175px;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Import Excel Data Siswa --}}
<div class="modal fade ek-modal" id="importStudentsModal" tabindex="-1" aria-labelledby="importStudentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="importStudentsModalLabel">
                        <i class="fa-solid fa-file-excel text-success me-2"></i>Import Data Siswa
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="ek-template-box mb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="fw-semibold" style="color: var(--ek-navy);">1. Unduh Template Excel</div>
                                <div class="small text-muted">Gunakan template resmi agar format kolom sesuai sistem.</div>
                            </div>

                            <a href="{{ route('admin.students.template') }}" class="ek-btn ek-btn-excel ek-btn-sm">
                                <i class="fa-solid fa-download"></i>
                                <span>Download Template</span>
                            </a>
                        </div>

                        <div class="small text-muted mt-2 pt-2 border-top">
                            Kolom wajib: <strong>NIS</strong>, <strong>Nama Siswa</strong>, <strong>Nama Kelas</strong>, dan <strong>Angkatan</strong>.
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="importExcelFile" class="form-label fw-semibold" style="color: var(--ek-navy);">
                            2. Pilih File Excel (.xlsx / .xls) <span class="text-danger">*</span>
                        </label>
                        <input type="file"
                               id="importExcelFile"
                               name="file"
                               class="form-control @error('file') is-invalid @enderror"
                               accept=".xlsx,.xls"
                               required>

                        @error('file')
                            <div class="ek-field-error">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror

                        <div class="form-text text-muted mt-2">
                            Maksimal ukuran file 5 MB. Data siswa yang sudah terdaftar (NIS duplikat) tidak akan ditimpa.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="ek-btn ek-btn-secondary ek-btn-sm" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="ek-btn ek-btn-primary ek-btn-sm" data-loading-text="Mengimpor...">
                        <i class="fa-solid fa-upload"></i>
                        <span>Import Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        var $angkatanFilter = $('#filterAngkatan');
        var $resetBtn = $('#resetAngkatanBtn');

        var studentsTable = $('#studentsTable').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[1, 'asc']],
            ajax: {
                url: "{{ route('admin.students.data') }}",
                type: 'GET',
                data: function (d) {
                    d.angkatan = $angkatanFilter.val() || '';
                }
            },
            columns: [
                { data: 'nis', name: 'students.nis' },
                { data: 'nama', name: 'students.nama' },
                { data: 'nama_kelas', name: 'classes.nama_kelas' },
                { data: 'nama_wali_kelas', name: 'wali.name' },
                {
                    data: 'aksi',
                    name: 'aksi',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],
            language: {
                processing: '<i class="fa-solid fa-spinner fa-spin me-1"></i> Memuat data...',
                lengthMenu: 'Tampilkan _MENU_ data',
                search: 'Cari:',
                searchPlaceholder: 'Cari NIS, nama, kelas...',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ siswa',
                infoEmpty: 'Menampilkan 0 data siswa',
                infoFiltered: '(difilter dari _MAX_ total siswa)',
                zeroRecords: 'Belum ada data siswa yang sesuai.',
                emptyTable: 'Belum ada data siswa.',
                paginate: {
                    first: '<i class="fa-solid fa-angles-left"></i>',
                    previous: '<i class="fa-solid fa-chevron-left"></i>',
                    next: '<i class="fa-solid fa-chevron-right"></i>',
                    last: '<i class="fa-solid fa-angles-right"></i>'
                }
            }
        });

        function syncResetButton() {
            var hasValue = ($angkatanFilter.val() || '') !== '';
            $resetBtn.toggleClass('d-none', !hasValue);
        }

        $angkatanFilter.on('change', function () {
            syncResetButton();
            studentsTable.ajax.reload();
        });

        $resetBtn.on('click', function () {
            $angkatanFilter.val('').trigger('change');
        });

        @if ($errors->has('file'))
            var importModalEl = document.getElementById('importStudentsModal');
            if (importModalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(importModalEl).show();
            }
        @endif
    });
</script>
@endpush
