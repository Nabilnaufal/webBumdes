<header class="site-header">
    <div class="container nav-inner flex items-center justify-between gap-5 w-auto min-h-[66px] py-2.5 pr-[13px] pl-[18px] max-[640px]:min-h-14 max-[640px]:py-2 max-[640px]:px-2.5">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">DS</span><span>Unit & UMKM<small>{{ $setting->nama_desa ?? 'Desa Sukamaju' }}</small></span></a>
        <nav class="nav-links">
            <a @class(['active' => $activePage === 'home']) href="{{ route('home') }}">Home</a>
            <a @class(['active' => $activePage === 'units']) href="{{ route('units.index') }}">Unit Desa</a>
            <a @class(['active' => $activePage === 'umkm']) href="{{ route('umkm.index') }}">UMKM</a>
            <a @class(['active' => $activePage === 'agenda']) href="{{ route('agenda.index') }}">Agenda</a>
            <a href="#">Profil Desa</a>
        </nav>
        <a class="btn" href="{{ route('admin.dashboard') }}">Login Admin</a>
        <button class="menu-btn" data-menu aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu">☰</button>
    </div>
    <nav id="mobile-nav" class="mobile-panel container" data-mobile-panel>
        <a href="{{ route('home') }}">Home</a><a href="{{ route('units.index') }}">Unit Desa</a><a href="{{ route('umkm.index') }}">UMKM</a><a href="{{ route('agenda.index') }}">Agenda</a><a href="#">Profil Desa</a><a href="{{ route('admin.dashboard') }}">Login Admin</a>
    </nav>
</header>
