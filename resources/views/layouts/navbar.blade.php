<header class="ek-navbar">
    <div class="ek-navbar-left">
        <button
            type="button"
            class="ek-navbar-toggle"
            id="ekSidebarToggle"
            aria-label="Buka menu navigasi"
            aria-controls="ekSidebar"
            aria-expanded="false"
        >
            <i class="fa-solid fa-bars"></i>
        </button>

        <h1 class="ek-navbar-title">@yield('page-title', 'Dashboard')</h1>
    </div>

    <div class="ek-navbar-right">
        @auth
            <span class="ek-user-name">{{ Auth::user()->name }}</span>
        @endauth

        <div class="ek-role-pill">
            @if (request()->routeIs('wali-kelas.*'))
                <i class="fa-solid fa-user-tie"></i>
                <span>Role : Wali Kelas</span>
            @elseif (request()->routeIs('guru.*'))
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Role : Guru Ekskul</span>
            @elseif (request()->routeIs('admin.*'))
                <i class="fa-solid fa-user-shield"></i>
                <span>Role : Admin</span>
            @endif
        </div>
    </div>
</header>
