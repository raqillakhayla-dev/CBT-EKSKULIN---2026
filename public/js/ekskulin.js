/* ==========================================================================
   Ekskulin Frontend Interactions
   Sidebar drawer, delete/reject confirmation modal, safe loading states
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Sidebar Drawer
    var sidebar = document.getElementById('ekSidebar');
    var backdrop = document.getElementById('ekSidebarBackdrop');
    var toggleBtn = document.getElementById('ekSidebarToggle');
    var closeBtn = document.getElementById('ekSidebarClose');

    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('is-open');
        if (backdrop) backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('show');
        document.body.style.overflow = '';
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (sidebar && sidebar.classList.contains('is-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) {
            closeSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992 && sidebar && sidebar.classList.contains('is-open')) {
            closeSidebar();
        }
    });

    // 2. Reusable Confirmation Modal for Delete / Reject Forms
    var confirmModalEl = document.getElementById('ekConfirmModal');
    var confirmMessageEl = document.getElementById('ekConfirmModalMessage');
    var confirmTitleEl = document.getElementById('ekConfirmModalTitle');
    var confirmSubmitBtn = document.getElementById('ekConfirmModalSubmit');
    var pendingForm = null;
    var bsConfirmModal = null;

    if (confirmModalEl && typeof bootstrap !== 'undefined') {
        bsConfirmModal = new bootstrap.Modal(confirmModalEl);

        confirmSubmitBtn.addEventListener('click', function () {
            if (!pendingForm) return;
            var formToSubmit = pendingForm;
            pendingForm = null;
            formToSubmit.dataset.confirmed = 'true';
            confirmSubmitBtn.disabled = true;
            confirmSubmitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Memproses...';
            formToSubmit.submit();
        });

        confirmModalEl.addEventListener('hidden.bs.modal', function () {
            pendingForm = null;
            confirmSubmitBtn.disabled = false;
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            var message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan tindakan ini?';

            if (!bsConfirmModal) {
                if (!window.confirm(message)) {
                    event.preventDefault();
                }
                return;
            }

            event.preventDefault();
            pendingForm = form;

            if (confirmTitleEl) {
                confirmTitleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
            }
            if (confirmMessageEl) {
                confirmMessageEl.textContent = message;
            }
            if (confirmSubmitBtn) {
                confirmSubmitBtn.innerHTML = form.getAttribute('data-confirm-button') || 'Ya, Lanjutkan';
            }

            bsConfirmModal.show();
        });
    });

    // 3. Safe Loading State on Standard Form Submissions
    // Preserves submitter name/value as hidden input before disabling button.
    document.querySelectorAll('form:not([data-no-loading])').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented) return;
            if (form.hasAttribute('data-confirm') && form.dataset.confirmed !== 'true') return;

            var submitter = event.submitter || form.querySelector('button[type="submit"]');
            if (!submitter || submitter.disabled) return;

            if (submitter.name && !form.querySelector('input[type="hidden"][name="' + submitter.name + '"]')) {
                var hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = submitter.name;
                hiddenInput.value = submitter.value;
                form.appendChild(hiddenInput);
            }

            if (submitter.getAttribute('data-loading-text')) {
                submitter.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + submitter.getAttribute('data-loading-text');
            } else {
                var originalText = submitter.textContent.trim();
                submitter.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + (originalText || 'Memproses...');
            }

            // Disable all submit buttons in this form to prevent double submission
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                btn.disabled = true;
            });
        });
    });

    // 4. Sync Checkbox Card Visual State
    document.querySelectorAll('.ek-check-card input[type="checkbox"]').forEach(function (checkbox) {
        var card = checkbox.closest('.ek-check-card');
        if (!card) return;

        var syncState = function () {
            card.classList.toggle('is-checked', checkbox.checked);
        };

        syncState();
        checkbox.addEventListener('change', syncState);
    });
});

