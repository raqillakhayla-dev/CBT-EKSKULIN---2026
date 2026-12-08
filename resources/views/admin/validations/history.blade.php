@extends('layouts.app')

@section('page-title', 'Riwayat Kehadiran')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    <div id="historyExportFeedback" aria-live="polite"></div>

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Riwayat Validasi Kehadiran</h2>
            <p class="ek-page-subtitle">Daftar kehadiran yang sudah dicatat atau divalidasi oleh Guru Ekskul dan Wali Kelas.</p>
        </div>

        <a href="{{ route('admin.validations.history.export') }}"
           id="btnExportHistory"
           data-base-url="{{ route('admin.validations.history.export') }}"
           class="ek-btn ek-btn-excel">
            <i class="fa-solid fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>

    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="ek-card-title">Log Validasi Kehadiran</h3>
                <span class="ek-badge ek-badge-navy">{{ $attendances->total() }} Riwayat</span>
            </div>
        </div>

        {{-- Pencarian & Filter untuk Tabel dan Export Excel --}}
        <div class="ek-table-toolbar">
            <div class="ek-table-search-group">
                <div class="ek-search-input-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text"
                           id="searchHistoryInput"
                           class="form-control"
                           placeholder="Cari siswa, ekskul, atau validator..."
                           aria-label="Cari riwayat kehadiran">
                </div>

                <select id="filterHistoryStatus" class="form-select" style="width: auto; min-width: 165px; min-height: 38px;" aria-label="Filter Status Kehadiran">
                    <option value="">Semua Kehadiran</option>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="tidak_hadir">Tidak Hadir</option>
                </select>

                <select id="filterHistoryValidation" class="form-select" style="width: auto; min-width: 165px; min-height: 38px;" aria-label="Filter Hasil Validasi">
                    <option value="">Semua Validasi</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>

                <button type="button" id="resetHistoryFilterBtn" class="ek-btn ek-btn-secondary ek-btn-sm d-none" style="min-height: 38px;">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Reset</span>
                </button>
            </div>
        </div>

        <div class="ek-table-wrap">
            <table class="table ek-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Ekstrakurikuler</th>
                        <th>Tanggal</th>
                        <th>Kehadiran</th>
                        <th>Hasil Validasi</th>
                        <th>Validator</th>
                        <th>Waktu Validasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr class="history-data-row"
                            data-search="{{ strtolower(($attendance->student->nama ?? '') . ' ' . ($attendance->student->nis ?? '') . ' ' . ($attendance->extracurricular->nama_ekskul ?? '') . ' ' . ($attendance->validatedBy->name ?? '')) }}"
                            data-status="{{ strtolower((string) $attendance->status) }}"
                            data-validasi="{{ strtolower((string) $attendance->status_validasi) }}">
                            <td class="text-muted fw-semibold">{{ $attendances->firstItem() + $loop->index }}</td>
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
                                @if ($attendance->status_validasi === 'disetujui')
                                    <span class="ek-badge ek-badge-success">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <span>Disetujui</span>
                                    </span>
                                @elseif ($attendance->status_validasi === 'ditolak')
                                    <span class="ek-badge ek-badge-danger">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        <span>Ditolak</span>
                                    </span>
                                @else
                                    <span class="ek-badge ek-badge-warning">Menunggu</span>
                                @endif
                            </td>
                            <td>{{ $attendance->validatedBy->name ?? '-' }}</td>
                            <td class="text-nowrap text-muted">
                                {{ $attendance->validated_at
                                    ? \Carbon\Carbon::parse($attendance->validated_at)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="ek-empty-state">
                                <i class="fa-regular fa-folder-open"></i>
                                <div class="fw-semibold mb-1">Belum ada riwayat validasi</div>
                                <div class="small">Riwayat persetujuan dan penolakan kehadiran akan tercatat di sini.</div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="historyNoSearchResult" style="display: none;">
                        <td colspan="8" class="ek-empty-state">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <div class="fw-semibold mb-1">Data riwayat tidak ditemukan pada halaman ini</div>
                            <div class="small">Ubah kata kunci filter atau klik Export Excel untuk mengunduh seluruh riwayat yang cocok.</div>
                        </td>
                    </tr>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var searchInput = document.getElementById('searchHistoryInput');
        var statusSelect = document.getElementById('filterHistoryStatus');
        var validationSelect = document.getElementById('filterHistoryValidation');
        var resetBtn = document.getElementById('resetHistoryFilterBtn');
        var exportBtn = document.getElementById('btnExportHistory');
        var feedbackContainer = document.getElementById('historyExportFeedback');
        var rows = document.querySelectorAll('.history-data-row');
        var noResultRow = document.getElementById('historyNoSearchResult');

        function buildExportUrl() {
            if (!exportBtn) return '';
            var baseUrl = exportBtn.getAttribute('data-base-url');
            var params = new URLSearchParams();
            var keyword = searchInput ? searchInput.value.trim() : '';
            var status = statusSelect ? statusSelect.value.trim() : '';
            var statusValidasi = validationSelect ? validationSelect.value.trim() : '';

            if (keyword !== '') params.set('search', keyword);
            if (status !== '') params.set('status', status);
            if (statusValidasi !== '') params.set('status_validasi', statusValidasi);

            var query = params.toString();
            return query ? baseUrl + '?' + query : baseUrl;
        }

        function filterHistoryRows() {
            var keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
            var status = statusSelect ? statusSelect.value.toLowerCase().trim() : '';
            var statusValidasi = validationSelect ? validationSelect.value.toLowerCase().trim() : '';
            var visibleCount = 0;

            rows.forEach(function (row) {
                var text = row.getAttribute('data-search') || '';
                var rowStatus = row.getAttribute('data-status') || '';
                var rowValidasi = row.getAttribute('data-validasi') || '';

                var matchKeyword = keyword === '' || text.includes(keyword);
                var matchStatus = status === '' || rowStatus === status;
                var matchValidasi = statusValidasi === '' || rowValidasi === statusValidasi;
                var visible = matchKeyword && matchStatus && matchValidasi;

                row.style.display = visible ? '' : 'none';
                if (visible) visibleCount++;
            });

            if (noResultRow) {
                noResultRow.style.display = (visibleCount === 0 && rows.length > 0) ? '' : 'none';
            }

            if (resetBtn) {
                resetBtn.classList.toggle('d-none', keyword === '' && status === '' && statusValidasi === '');
            }

            if (exportBtn) {
                exportBtn.setAttribute('href', buildExportUrl());
            }
        }

        function showExportAlert(type, message) {
            if (!feedbackContainer) return;
            var icon = type === 'success'
                ? '<i class="fa-solid fa-circle-check mt-1"></i>'
                : '<i class="fa-solid fa-circle-exclamation mt-1"></i>';

            feedbackContainer.innerHTML =
                '<div class="alert alert-' + type + ' alert-dismissible fade show ek-alert" role="alert">' +
                    icon +
                    '<div class="flex-grow-1"></div>' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>' +
                '</div>';

            feedbackContainer.querySelector('.flex-grow-1').textContent = message;
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterHistoryRows);
        }

        if (statusSelect) {
            statusSelect.addEventListener('change', filterHistoryRows);
        }

        if (validationSelect) {
            validationSelect.addEventListener('change', filterHistoryRows);
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (searchInput) searchInput.value = '';
                if (statusSelect) statusSelect.value = '';
                if (validationSelect) validationSelect.value = '';
                filterHistoryRows();
            });
        }

        if (exportBtn) {
            exportBtn.addEventListener('click', function (event) {
                if (!window.fetch || !window.URL) return;
                event.preventDefault();

                if (exportBtn.dataset.exporting === 'true') return;
                exportBtn.dataset.exporting = 'true';

                var originalHtml = exportBtn.innerHTML;
                exportBtn.classList.add('disabled');
                exportBtn.setAttribute('aria-disabled', 'true');
                exportBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Menyiapkan Excel...</span>';

                fetch(buildExportUrl(), {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Export gagal');
                    }

                    var disposition = response.headers.get('Content-Disposition') || '';
                    var match = disposition.match(/filename\*?=(?:UTF-8'')?"?([^";\n]+)"?/i);
                    var filename = match && match[1]
                        ? decodeURIComponent(match[1])
                        : 'Riwayat_Kehadiran_Ekskulin.xlsx';

                    return response.blob().then(function (blob) {
                        return { blob: blob, filename: filename };
                    });
                })
                .then(function (result) {
                    var blobUrl = window.URL.createObjectURL(result.blob);
                    var link = document.createElement('a');
                    link.href = blobUrl;
                    link.download = result.filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    setTimeout(function () {
                        window.URL.revokeObjectURL(blobUrl);
                    }, 1000);

                    showExportAlert('success', 'File Excel (' + result.filename + ') berhasil diunduh.');
                })
                .catch(function () {
                    showExportAlert('danger', 'Gagal mengunduh file Excel riwayat kehadiran. Silakan coba lagi.');
                })
                .finally(function () {
                    exportBtn.dataset.exporting = 'false';
                    exportBtn.classList.remove('disabled');
                    exportBtn.removeAttribute('aria-disabled');
                    exportBtn.innerHTML = originalHtml;
                });
            });
        }
    });
</script>
@endpush
