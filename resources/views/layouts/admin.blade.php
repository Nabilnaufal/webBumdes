<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Admin') - {{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    @stack('styles')
</head>
<body class="admin-body antialiased selection:bg-sky-300/30 selection:text-white">
    <div class="admin-mobile-bar" aria-label="Navigasi panel administrasi">
        <button class="admin-menu" type="button" aria-expanded="false" aria-controls="admin-sidebar" aria-label="Buka menu">☰</button>
        <div class="admin-mobile-identity">
            <span>Panel {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}</span>
            <strong>{{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}</strong>
        </div>
    </div>
    <div class="admin-menu-backdrop" aria-hidden="true"></div>

    <div class="admin-shell grid grid-cols-1 min-[961px]:grid-cols-[260px_minmax(0,1fr)] min-h-screen">
        @include('partials.admin-sidebar', ['activePage' => trim($__env->yieldContent('active', ''))])

        <main class="admin-main min-w-0 pr-6 pl-2 max-[960px]:px-4">
            @yield('topbar')

            <div class="admin-content pt-2 pb-10">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/js/ui.js') }}"></script>
    @stack('scripts')
</body>
</html>
