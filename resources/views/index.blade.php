@extends('layouts.public')

@section('title', 'Bumdes Marindal 2 — ' . ($setting->nama_desa ?? 'Bumdes Marindal 2'))
@section('active', 'home')

@section('content')
    <section class="hero video-hero overflow-hidden relative min-h-[500px]">
        {{-- YouTube Background Video --}}
        <iframe class="absolute inset-0 w-full h-full object-cover scale-150 pointer-events-none"
           src="https://www.youtube.com/embed/nQEvOI4Xib8?si=isNxXRNgEMGg_-VL"
            title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen></iframe>

        <div class="video-placeholder" aria-hidden="true"></div>

        <div class="container hero-content relative z-10" data-aos="fade-up">
            <span class="eyebrow">Selamat datang di website resmi</span>
            <h1>Bumdes Marindal 2</h1>
            <div
                class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <button type="button" class="btn secondary play-cta cursor-pointer flex items-center gap-2"
                    onclick="openVideoModal()">
                    <span class="play-icon">▶</span>
                    <span>Putar Video Profil</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Modal Video Profil YouTube --}}
    <div id="videoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4 backdrop-blur-md">
        <div class="relative w-full max-w-4xl rounded-2xl bg-slate-950 overflow-hidden shadow-2xl border border-white/20">
            <div class="flex items-center justify-between px-5 py-3.5 bg-slate-900 border-b border-white/10 text-white">
                <span class="text-sm font-extrabold flex items-center gap-2">
                    <i class="fa-solid fa-circle-play text-emerald-400"></i> Video Profil
                    {{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}
                </span>
                <button type="button" onclick="closeVideoModal()"
                    class="text-slate-400 hover:text-white text-2xl font-bold px-2 py-0.5 leading-none transition-colors">&times;</button>
            </div>
            <div class="relative aspect-video w-full bg-black">
                <iframe id="modalYoutubeIframe" class="w-full h-full" src="" title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function openVideoModal() {
                const modal = document.getElementById('videoModal');
                const iframe = document.getElementById('modalYoutubeIframe');
                iframe.src="https://www.youtube.com/embed/nQEvOI4Xib8?si=isNxXRNgEMGg_-VL" ;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeVideoModal() {
                const modal = document.getElementById('videoModal');
                const iframe = document.getElementById('modalYoutubeIframe');
                iframe.src = "";
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }

            document.getElementById('videoModal')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeVideoModal();
                }
            });
        </script>
    @endpush

    <section class="section py-24 max-[640px]:py-[52px]">
        <div
            class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
            <div class="photo overflow-hidden rounded-3xl shadow-2xl" data-aos="zoom-in">
                <img class="w-full h-[400px] object-cover"
                    src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=900&auto=format&fit=crop"
                    alt="Bumdes Marindal 2">
            </div>
            <div>
                <div class="kicker">Satu pintu potensi</div>
                    <h2>Ruang untuk produk Bumdes dan usaha lokal.</h2>
                <p class="mt-[18px]">
                    {{ $setting->deskripsi ?? 'Portal ini memusatkan informasi kelembagaan desa, program unit, daftar UMKM, dan produk warga agar mudah diakses publik serta dikelola secara efisien.' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Bumdes Products Section -->
    <section class="section soft py-24 max-[640px]:py-[52px]">
        <div class="container">
            <div data-aos="fade-up"
                class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
                <div>
                    <div class="kicker">Produk Bumdes</div>
                    <h2>Produk unggulan Bumdes Marindal 2.</h2>
                </div>
                <a class="btn ghost" href="{{ route('bumdes-products.index') }}">Lihat semua produk Bumdes →</a>
            </div>

            <div class="grid grid-3 grid-cols-2 gap-3 min-w-0 min-[641px]:grid-cols-3 min-[641px]:gap-[22px] min-[1100px]:grid-cols-4">
                @forelse ($bumdesProducts as $i => $product)
                    <a data-aos="fade-up" data-aos-delay="{{ $i * 100 }}"
                        class="card product-card"
                        href="{{ route('bumdes-products.show', $product) }}">
                        <div class="product-media media relative aspect-square w-full overflow-hidden">
                            <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105"
                                src="{{ $product->foto ? asset('storage/' . $product->foto) : 'https://placehold.co/800x560/d9ead5/1b4332?text=' . urlencode($product->nama) }}"
                                alt="{{ $product->nama }}">
                            @if ($product->kategori)
                                <span
                                    class="badge absolute left-2 top-2 bg-[rgba(8,24,18,0.78)] px-2 py-1 text-[10px] text-white backdrop-blur-md min-[641px]:left-4 min-[641px]:top-4 min-[641px]:px-3 min-[641px]:text-xs">{{ $product->kategori }}</span>
                            @endif
                        </div>
                        <div class="product-body card-body p-3 min-[641px]:p-4">
                            <h3 class="product-title line-clamp-2 text-sm min-[641px]:text-base">{{ $product->nama }}</h3>
                            <p class="product-price mt-2 text-xs font-bold text-[var(--primary)] min-[641px]:text-sm">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}{{ $product->satuan ? ' / ' . $product->satuan : '' }}</p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-2 card p-8 text-center text-[var(--muted)] min-[641px]:col-span-3 min-[1100px]:col-span-4">
                        Belum ada produk Bumdes yang ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- UMKM Section -->
    <section class="section py-24 max-[640px]:py-[52px]">
        <div class="container">
            <div data-aos="fade-up"
                class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
                <div>
                    <div class="kicker">Dari warga untuk semua</div>
                    <h2>UMKM pilihan {{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}.</h2>
                </div>
                <a class="btn ghost" href="{{ route('umkm.index') }}">Jelajahi UMKM →</a>
            </div>

            <div class="grid grid-3 gap-[18px] min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-3">
                @forelse ($umkms as $i => $umkm)
                    <a data-aos="fade-up" data-aos-delay="{{ $i * 100 }}" class="card umkm-card"
                        href="{{ route('umkm.show', $umkm) }}">
                        <div
                            class="media relative h-[215px] overflow-hidden max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                            <img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : 'https://placehold.co/700x480/e4f3e5/1b4332?text=' . urlencode($umkm->nama) }}"
                                alt="{{ $umkm->nama }}">
                            @if ($umkm->kategori)
                                <span class="badge">{{ $umkm->kategori }}</span>
                            @endif
                        </div>
                        <div class="card-body p-[var(--panel-padding)]">
                            <h3>{{ $umkm->nama }}</h3>
                            <p class="meta mt-[7px]">
                                {{ $umkm->pemilik ?: '-' }}{{ $umkm->alamat ? ' · ' . \Str::limit($umkm->alamat, 30) : '' }}
                            </p>
                            <p class="mt-[12px]">
                                {{ $umkm->deskripsi ? \Str::limit($umkm->deskripsi, 90) : 'Usaha lokal dari warga desa.' }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="min-[641px]:col-span-3 card p-8 text-center text-[var(--muted)]">
                        Belum ada UMKM aktif.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
