<header class="site-header">
    <div class="container nav-inner flex items-center justify-between gap-5 w-auto min-h-[66px] py-2.5 pr-[13px] pl-[18px] max-[640px]:min-h-14 max-[640px]:py-2 max-[640px]:px-2.5">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">@if($setting->logo)<img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Bumdes" class="h-8 w-8 object-contain">@else DS @endif</span><span>Bumdes Marindal 2<small>{{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}</small></span></a>
        <nav class="nav-links">
            <a @class(['active' => $activePage === 'home']) href="{{ route('home') }}">Home</a>
            <a @class(['active' => $activePage === 'bumdes-products']) href="{{ route('bumdes-products.index') }}">Produk Bumdes</a>
            <a @class(['active' => $activePage === 'umkm']) href="{{ route('umkm.index') }}">UMKM</a>
            <a @class(['active' => $activePage === 'agenda']) href="{{ route('agenda.index') }}">Berita Bumdesa</a>
            <a href="#">Profil Desa</a>
        </nav>
        <button class="menu-btn" data-menu aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu">☰</button>
    </div>
    <nav id="mobile-nav" class="mobile-panel container" data-mobile-panel>
        <a href="{{ route('home') }}">Home</a><a href="{{ route('bumdes-products.index') }}">Produk Bumdes</a><a href="{{ route('umkm.index') }}">UMKM</a><a href="{{ route('agenda.index') }}">Berita Bumdesa</a><a href="#">Profil Desa</a>
    </nav>
</header>
