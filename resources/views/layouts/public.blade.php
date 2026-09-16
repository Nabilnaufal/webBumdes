<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bumdes Marindal 2') - {{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Bumdes" class="brand-mark">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    @stack('styles')
</head>
<body class="antialiased selection:bg-sky-300/30 selection:text-white">
    @include('partials.site-header', ['activePage' => trim($__env->yieldContent('active', ''))])

    <main>
        <div class="container my-4">
            @include('partials.flash')
        </div>
        @yield('content')
    </main>

    @stack('modals')
    @include('partials.site-footer')
    <button class="scroll-top" data-scroll-top aria-label="Kembali ke atas">↑</button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="{{ asset('assets/js/ui.js') }}"></script>
    @stack('scripts')
</body>
</html>
