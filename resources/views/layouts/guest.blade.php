<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
       <link rel="icon" src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Bumdes" class="brand-mark">
        <title>{{ config('app.name', 'Bumdes Desa Marindal') }}</title>

        <!-- Fonts & Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased selection:bg-sky-300/30 selection:text-white" style="background: var(--page-bg, #f7f8f2);">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark text-xl w-12 h-12 rounded-2xl flex items-center justify-center bg-(--primary) text-white font-extrabold shadow-md">DS</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-7 bg-white shadow-xl overflow-hidden sm:rounded-2xl border border-(--line)">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

