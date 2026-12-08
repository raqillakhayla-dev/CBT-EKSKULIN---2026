<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    @stack('styles')
</head>
<body>
    <div class="ek-app-shell">
        @include('layouts.sidebar-wali-kelas')

        <div class="main-content">
            @include('layouts.navbar')

            @yield('content')
        </div>
    </div>

    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
