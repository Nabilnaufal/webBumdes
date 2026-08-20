@extends('layouts.public')

@section('title', 'Unit Desa & UMKM — ' . ($setting->nama_desa ?? 'Desa Sukamaju'))
@section('active', 'home')

@section('content')
<section class="hero video-hero">
    <div class="video-placeholder" aria-hidden="true"></div>
    <div class="container hero-content" data-aos="fade-up">
        <span class="eyebrow">Kelembagaan dan potensi warga</span>
        <h1>Unit Desa & UMKM {{ $setting->nama_desa ?? 'Sukamaju' }}</h1>
        <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
            <a class="btn secondary" href="{{ route('units.index') }}">Lihat Unit Desa</a>
            <a class="btn ghost" href="{{ route('umkm.index') }}">Jelajahi UMKM</a>
        </div>
    </div>
</section>

<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
        <div class="photo overflow-hidden rounded-3xl shadow-2xl" data-aos="zoom-in">
            <img class="w-full h-[400px] object-cover" src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=900&auto=format&fit=crop" alt="Unit desa dan UMKM {{ $setting->nama_desa ?? 'Sukamaju' }}">
        </div>
        <div>
            <div class="kicker">Satu pintu potensi</div>
            <h2>Ruang untuk unit desa dan usaha lokal.</h2>
            <p class="mt-[18px]">{{ $setting->deskripsi ?? 'Portal ini memusatkan informasi kelembagaan desa, program unit, daftar UMKM, dan produk warga agar mudah diakses publik serta dikelola secara efisien.' }}</p>
        </div>
    </div>
</section>

<!-- Unit Desa Section -->
<section class="section soft py-24 max-[640px]:py-[52px]">
    <div class="container">
        <div data-aos="fade-up" class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
            <div>
                <div class="kicker">Kelembagaan</div>
                <h2>Unit desa yang menggerakkan warga.</h2>
            </div>
            <a class="btn ghost" href="{{ route('units.index') }}">Semua Unit Desa →</a>
        </div>

        <div class="grid grid-3 gap-[22px] min-w-0 max-[640px]:gap-4 grid-cols-1 min-[641px]:grid-cols-3">
            
            <!-- BUMDes -->
            <a data-aos="fade-up" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
                <div class="media relative h-[190px] w-full overflow-hidden">
                    <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop" alt="BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}">
                    <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Ekonomi</span>
                </div>
                <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between">
                    <h3>BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)]">Mengelola usaha desa dan membuka lapangan kerja warga.</p>
                </div>
            </a>

            <!-- PKK -->
            <a data-aos="fade-up" data-aos-delay="100" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
                <div class="media relative h-[190px] w-full overflow-hidden">
                    <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?q=80&w=800&auto=format&fit=crop" alt="PKK {{ $setting->nama_desa ?? 'Desa Sukamaju' }}">
                    <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Sosial & Keluarga</span>
                </div>
                <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between">
                    <h3>PKK {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)]">Mendorong keluarga sehat, posyandu, dan kriya ibu-ibu.</p>
                </div>
            </a>

            <!-- Karang Taruna -->
            <a data-aos="fade-up" data-aos-delay="200" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', 'bumdes-sukamaju') }}">
                <div class="media relative h-[190px] w-full overflow-hidden">
                    <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=800&auto=format&fit=crop" alt="Karang Taruna">
                    <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">Kepemudaan</span>
                </div>
                <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between">
                    <h3>Karang Taruna</h3>
                    <p class="mt-[10px] text-sm text-[var(--muted)]">Ruang tumbuh pemuda, event olahraga, dan kreativitas.</p>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- UMKM Section -->
<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container">
        <div data-aos="fade-up" class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
            <div>
                <div class="kicker">Dari warga untuk semua</div>
                <h2>UMKM pilihan {{ $setting->nama_desa ?? 'Sukamaju' }}.</h2>
            </div>
            <a class="btn ghost" href="{{ route('umkm.index') }}">Jelajahi UMKM →</a>
        </div>

        <div class="grid grid-3 gap-[18px] min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-3">
            <a data-aos="fade-up" class="card umkm-card" href="{{ route('umkm.show', 'kopi-lereng-sukamaju') }}">
                <div class="media relative h-[215px] overflow-hidden max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                    <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=700&auto=format&fit=crop" alt="Produk Kopi Lereng">
                    <span class="badge">Kuliner</span>
                </div>
                <div class="card-body p-[var(--panel-padding)]">
                    <h3>Kopi Lereng Sukamaju</h3>
                    <p class="meta mt-[7px]">Andi Pratama · Dusun Mekar</p>
                    <p class="mt-[12px]">Kopi arabika khas lereng bukit dengan aroma cita rasa alami.</p>
                </div>
            </a>

            <a data-aos="fade-up" class="card umkm-card" href="{{ route('umkm.show', 'kopi-lereng-sukamaju') }}">
                <div class="media relative h-[215px] overflow-hidden max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                    <img src="https://images.unsplash.com/photo-1590736704728-f4730bb30770?q=80&w=700&auto=format&fit=crop" alt="Kerajinan anyaman">
                    <span class="badge">Kerajinan</span>
                </div>
                <div class="card-body p-[var(--panel-padding)]">
                    <h3>Anyaman Rasa</h3>
                    <p class="meta mt-[7px]">Siti Aminah · Dusun Nusa</p>
                    <p class="mt-[12px]">Kerajinan anyaman bambu & serat alam dengan estetika modern.</p>
                </div>
            </a>

            <a data-aos="fade-up" class="card umkm-card" href="{{ route('umkm.show', 'kopi-lereng-sukamaju') }}">
                <div class="media relative h-[215px] overflow-hidden max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                    <img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?q=80&w=700&auto=format&fit=crop" alt="Produk olahan pangan">
                    <span class="badge">Olahan Pangan</span>
                </div>
                <div class="card-body p-[var(--panel-padding)]">
                    <h3>Rasa Kebun</h3>
                    <p class="meta mt-[7px]">Lina Wulandari · Dusun Jaya</p>
                    <p class="mt-[12px]">Selai dan keripik buah-buahan lokal alami tanpa bahan pengawet.</p>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection

