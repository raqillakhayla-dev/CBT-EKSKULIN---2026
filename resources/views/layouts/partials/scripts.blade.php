{{-- Backdrop Mobile Sidebar --}}
<div class="ek-sidebar-backdrop" id="ekSidebarBackdrop" aria-hidden="true"></div>

{{-- Modal Konfirmasi Hapus / Penolakan --}}
<div class="modal fade ek-modal" id="ekConfirmModal" tabindex="-1" aria-labelledby="ekConfirmModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ekConfirmModalTitle">Konfirmasi Tindakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start gap-3">
                    <div class="ek-stat-icon ek-stat-icon-danger flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <p class="mb-0 pt-1" id="ekConfirmModalMessage">
                        Yakin ingin melanjutkan tindakan ini?
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="ek-btn ek-btn-secondary ek-btn-sm" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="ek-btn ek-btn-danger ek-btn-sm" id="ekConfirmModalSubmit">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Konfigurasi AJAX --}}
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

{{-- Ekskulin Interactions --}}
<script src="{{ asset('js/ekskulin.js') }}?v={{ filemtime(public_path('js/ekskulin.js')) }}"></script>

