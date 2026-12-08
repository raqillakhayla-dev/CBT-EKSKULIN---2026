@php
    $isWaliKelas = \App\Models\UserRole::where('user_id', auth()->id())
        ->where('role', 'wali_kelas')
        ->exists();
@endphp

<aside class="ek-sidebar" id="ekSidebar" aria-label="Navigasi Guru Ekskul">
    <div class="ek-sidebar-brand">
        <a href="{{ route('guru.dashboard') }}" class="ek-brand-link">
            <span class="ek-brand-mark">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span>
                <span class="ek-brand-text">Ekskulin</span>
                <span class="ek-brand-sub">Portal Pembina</span>
            </span>
        </a>

        <button type="button" class="ek-sidebar-close" id="ekSidebarClose" aria-label="Tutup menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <nav class="ek-sidebar-nav">
        <p class="ek-sidebar-group-title">Guru Ekskul</p>
        <ul class="ek-sidebar-menu">
            <li>
                <a href="{{ route('guru.dashboard') }}"
                   class="ek-sidebar-link {{ request()->routeIs('guru.dashboard', 'guru.attendance.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard Guru Ekskul</span>
                </a>
            </li>
        </ul>

        @if ($isWaliKelas)
            <p class="ek-sidebar-group-title">Wali Kelas</p>
            <ul class="ek-sidebar-menu">
                <li>
                    <a href="{{ route('wali-kelas.dashboard') }}"
                       class="ek-sidebar-link {{ request()->routeIs('wali-kelas.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard Wali Kelas</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('wali-kelas.validations.index') }}"
                       class="ek-sidebar-link {{ request()->routeIs('wali-kelas.validations.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <span>Validasi Kehadiran</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('wali-kelas.validations.history') }}"
                       class="ek-sidebar-link {{ request()->routeIs('wali-kelas.validations.history') ? 'active' : '' }}">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Riwayat Validasi</span>
                    </a>
                </li>
            </ul>
        @endif
    </nav>

    <div class="ek-sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="ek-logout-btn" data-loading-text="Keluar...">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
