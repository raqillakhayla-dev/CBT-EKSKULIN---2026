
@extends('layouts.app')

@section('page-title', 'Kelola Pengguna')

@section('content')
<div class="ek-page">

    @include('layouts.partials.alerts')

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Kelola Pengguna</h2>
            <p class="ek-page-subtitle">Kelola akun pengguna dan hak akses multi-role dalam sistem Ekskulin.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="ek-btn ek-btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <div class="ek-card ek-card-flush">
        <div class="ek-card-header">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h3 class="ek-card-title">Daftar Pengguna</h3>
                <span class="ek-badge ek-badge-navy">{{ $users->total() }} Pengguna</span>
            </div>
        </div>

        <div class="ek-table-toolbar">
            <div class="ek-table-search-group">
                <div class="ek-search-input-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text"
                           id="searchUserInput"
                           class="form-control"
                           placeholder="Cari nama, username, atau email..."
                           aria-label="Cari pengguna">
                </div>

                <select id="filterUserRole"
                        class="form-select searchable-select"
                        data-search-placeholder="Cari role..."
                        style="width: auto; min-width: 170px; min-height: 38px;"
                        aria-label="Filter Role">

                    <option value="">Semua Role</option>
                    <option value="admin">Admin</option>
                    <option value="guru_eksku">Guru Ekskul</option>
                    <option value="wali_kelas">Wali Kelas</option>
                </select>

                <button type="button"
                        id="resetUserFilterBtn"
                        class="ek-btn ek-btn-secondary ek-btn-sm d-none"
                        style="min-height: 38px;">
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
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center" style="width: 185px;">Aksi</th>
                    </tr>
                </thead>

                <tbody id="usersTableBody">
                    @forelse ($users as $user)
                        @php
                            $roleKeys = $user->userRoles->pluck('role')->implode(',');
                        @endphp

                        <tr class="user-data-row"
                            data-search="{{ strtolower($user->name . ' ' . $user->username . ' ' . $user->email) }}"
                            data-roles="{{ strtolower($roleKeys) }}">

                            <td class="text-muted fw-semibold">
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold" style="color: var(--ek-navy);">
                                {{ $user->name }}
                            </td>

                            <td>
                                <span class="ek-username">{{ $user->username }}</span>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($user->userRoles as $userRole)
                                        @if ($userRole->role === 'admin')
                                            <span class="ek-badge ek-badge-navy">Admin</span>
                                        @elseif ($userRole->role === 'guru_eksku')
                                            <span class="ek-badge ek-badge-teal">Guru Ekskul</span>
                                        @elseif ($userRole->role === 'wali_kelas')
                                            <span class="ek-badge ek-badge-info">Wali Kelas</span>
                                        @else
                                            <span class="ek-badge ek-badge-neutral">
                                                {{ str_replace('_', ' ', ucfirst($userRole->role)) }}
                                            </span>
                                        @endif
                                    @empty
                                        <span class="text-muted small">Belum memiliki role</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="text-center">
                                <div class="ek-table-actions">
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                       class="ek-btn ek-btn-teal ek-btn-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Ubah</span>
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menghapus akun pengguna {{ $user->name }}?"
                                          data-confirm-title="Hapus Pengguna"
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
                                <div class="fw-semibold mb-1">Belum ada data pengguna</div>
                                <div class="small">
                                    Tambahkan akun baru menggunakan tombol Tambah Pengguna di atas.
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="usersNoSearchResult" style="display: none;">
                        <td colspan="6" class="ek-empty-state">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <div class="fw-semibold mb-1">Pengguna tidak ditemukan pada halaman ini</div>
                            <div class="small">
                                Ubah kata kunci pencarian atau reset filter untuk melihat seluruh daftar pengguna.
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="ek-pagination-wrap">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var searchInput = document.getElementById('searchUserInput');
        var roleSelect = document.getElementById('filterUserRole');
        var resetBtn = document.getElementById('resetUserFilterBtn');
        var rows = document.querySelectorAll('.user-data-row');
        var noResultRow = document.getElementById('usersNoSearchResult');

        function filterUserRows() {
            var keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
            var role = roleSelect ? roleSelect.value.toLowerCase().trim() : '';
            var visibleCount = 0;

            rows.forEach(function (row) {
                var text = row.getAttribute('data-search') || '';
                var rowRoles = (row.getAttribute('data-roles') || '').split(',');

                var matchKeyword = keyword === '' || text.includes(keyword);
                var matchRole = role === '' || rowRoles.includes(role);
                var visible = matchKeyword && matchRole;

                row.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCount++;
                }
            });

            if (noResultRow) {
                noResultRow.style.display =
                    (visibleCount === 0 && rows.length > 0) ? '' : 'none';
            }

            if (resetBtn) {
                resetBtn.classList.toggle(
                    'd-none',
                    keyword === '' && role === ''
                );
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterUserRows);
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', filterUserRows);
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (searchInput) {
                    searchInput.value = '';
                }

                if (roleSelect) {
                    roleSelect.value = '';

                    roleSelect.dispatchEvent(
                        new Event('change', { bubbles: true })
                    );
                }

                filterUserRows();
            });
        }
    });
</script>
@endpush
