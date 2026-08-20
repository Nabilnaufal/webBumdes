@extends('layouts.public')

@section('title', 'Unit Desa — ' . ($setting->nama_desa ?? 'Desa Sukamaju'))
@section('active', 'units')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('home') }}">Home</a> / Unit Desa
</div>

<section class="page-hero" data-aos="fade-up">
    <div class="container">
        <div class="kicker">Kelembagaan warga</div>
        <h1>Unit {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h1>
        <p>Organisasi, komunitas, dan ruang kolaborasi yang menjaga desa tetap bergerak.</p>
    </div>
</section>

<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container grid grid-3 gap-[22px] min-w-0 max-[640px]:gap-4 grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3">
        
        <!-- Unit 1: BUMDes -->
        <a data-aos="fade-up" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
            <div class="media relative h-[210px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop" alt="BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}">
                <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Ekonomi</span>
            </div>
            <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                <div>
                    <h3 class="text-xl font-bold text-[var(--ink)]">BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">Mengelola usaha desa, unit pertokoan, dan membuka lapangan kerja warga.</p>
                </div>
                <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail →</span>
            </div>
        </a>

        <!-- Unit 2: PKK Desa -->
        <a data-aos="fade-up" data-aos-delay="100" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
            <div class="media relative h-[210px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?q=80&w=800&auto=format&fit=crop" alt="PKK {{ $setting->nama_desa ?? 'Desa Sukamaju' }}">
                <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Sosial & Keluarga</span>
            </div>
            <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                <div>
                    <h3 class="text-xl font-bold text-[var(--ink)]">PKK {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">Menguatkan kesejahteraan keluarga, pos kesehatan, dan pelatihan kriya ibu-ibu.</p>
                </div>
                <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail →</span>
            </div>
        </a>

        <!-- Unit 3: Karang Taruna -->
        <a data-aos="fade-up" data-aos-delay="200" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
            <div class="media relative h-[210px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=800&auto=format&fit=crop" alt="Karang Taruna">
                <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Kepemudaan</span>
            </div>
            <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                <div>
                    <h3 class="text-xl font-bold text-[var(--ink)]">Karang Taruna</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">Wadah pemuda berkreasi, event olahraga, dan kegiatan sosial kemasyarakatan.</p>
                </div>
                <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail →</span>
            </div>
        </a>

        <!-- Unit 4: Posyandu -->
        <a data-aos="fade-up" data-aos-delay="300" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
            <div class="media relative h-[210px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=800&auto=format&fit=crop" alt="Posyandu Desa">
                <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Kesehatan</span>
            </div>
            <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                <div>
                    <h3 class="text-xl font-bold text-[var(--ink)]">Posyandu Desa</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">Layanan pemeriksaan gizi, imunisasi ibu dan balita berbasis gotong royong.</p>
                </div>
                <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail →</span>
            </div>
        </a>

        <!-- Unit 5: Gapoktan -->
        <a data-aos="fade-up" data-aos-delay="400" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
            <div class="media relative h-[210px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=800&auto=format&fit=crop" alt="Gapoktan {{ $setting->nama_desa ?? 'Sukamaju' }}">
                <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Pertanian</span>
            </div>
            <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                <div>
                    <h3 class="text-xl font-bold text-[var(--ink)]">Gapoktan {{ $setting->nama_desa ?? 'Sukamaju' }}</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">Gabungan kelompok tani yang menyokong ketahanan pangan dan hasil panen unggul.</p>
                </div>
                <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail →</span>
            </div>
        </a>

        <!-- Unit 6: Koperasi Warga -->
        <a data-aos="fade-up" data-aos-delay="500" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
            <div class="media relative h-[210px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1556742049-0a67daf40955?q=80&w=800&auto=format&fit=crop" alt="Koperasi Warga {{ $setting->nama_desa ?? 'Sukamaju' }}">
                <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Keuangan Warga</span>
            </div>
            <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                <div>
                    <h3 class="text-xl font-bold text-[var(--ink)]">Koperasi Warga</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">Akses simpan pinjam modal usaha dan distribusi kebutuhan pokok warga desa.</p>
                </div>
                <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail →</span>
            </div>
        </a>

    </div>
</section>

<section class="section tight py-[66px] max-[640px]:py-[42px]">
    <div class="container">
        <div class="cta" data-aos="fade-up">
            <div class="kicker !text-[#d9ecff]">Potensi Warga</div>
            <h2>Eksplor UMKM {{ $setting->nama_desa ?? 'Desa Sukamaju' }}.</h2>
            <p class="mt-[14px]">Temukan usaha lokal, produk unggulan, dan karya warga yang tumbuh dari unit serta komunitas desa.</p>
            <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <a class="btn secondary" href="{{ route('umkm.index') }}">Lihat UMKM Desa</a>
            </div>
        </div>
    </div>
</section>
@endsection

