<aside class="ek-sidebar" id="ekSidebar" aria-label="Navigasi Admin">
    <div class="ek-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="ek-brand-link">
            <span class="ek-brand-mark">
                <i class="fa-solid fa-graduation-cap"></i>
            </span>
            <span>
                <span class="ek-brand-text">Ekskulin</span>
                <span class="ek-brand-sub">Portal Admin</span>
            </span>
        </a>

        <button type="button" class="ek-sidebar-close" id="ekSidebarClose" aria-label="Tutup menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <nav class="ek-sidebar-nav">
        <p class="ek-sidebar-group-title">Menu Utama</p>
        <ul class="ek-sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.students.index') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Data Siswa</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.classes.index') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chalkboard"></i>
                    <span>Data Kelas</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.extracurriculars.index') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.extracurriculars.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-trophy"></i>
                    <span>Data Ekstrakurikuler</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.users.index') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Data Pengguna &amp; Role</span>
                </a>
            </li>
        </ul>

        <p class="ek-sidebar-group-title">Absensi &amp; Riwayat</p>
        <ul class="ek-sidebar-menu">
            <li>
                <a href="{{ route('admin.attendances.index') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.attendances.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Rekap Kehadiran</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.validations.history') }}"
                   class="ek-sidebar-link {{ request()->routeIs('admin.validations.history') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Riwayat Kehadiran</span>
                </a>
            </li>
        </ul>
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
