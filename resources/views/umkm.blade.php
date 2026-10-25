@extends('layouts.public')

@section('title', 'UMKM Lokal - ' . ($setting->nama_desa ?? 'Bumdes Desa Marindal'))
@section('active', 'umkm')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('home') }}">Home</a> / UMKM
</div>

<section class="page-hero" data-aos="fade-up">
    <div class="container">
        <div class="kicker">Pasar warga</div>
        <h1>UMKM {{ $setting->nama_desa ?? 'Bumdes Desa Marindal' }}</h1>
        <p>Temukan usaha lokal, kenali pemiliknya, dan dukung karya dari desa.</p>
    </div>
</section>

{{-- Search Bar --}}
<section class="py-6 max-[640px]:py-4">
    <div class="container">
        <form method="GET" action="{{ route('umkm.index') }}" class="flex flex-wrap items-center gap-3 max-[640px]:flex-col max-[640px]:items-stretch">
            <div class="relative flex-1 min-w-[220px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none z-10"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama UMKM, kategori, atau pemilik..."
                       class="input !pl-10 w-full" autocomplete="off">
            </div>
            <button type="submit"
                    class="btn flex items-center gap-2 px-5 py-3 text-sm rounded-xl">
                <i class="fa-solid fa-magnifying-glass"></i> Cari
            </button>
            @if ($search)
                <a href="{{ route('umkm.index') }}"
                   class="btn ghost flex items-center gap-1.5 px-4 py-3 text-sm rounded-xl">
                    <i class="fa-solid fa-xmark"></i> Hapus
                </a>
            @endif
        </form>

        @if ($search)
            <p class="text-sm mt-3" style="color:var(--muted)">
                Hasil pencarian untuk "<strong style="color:var(--ink)">{{ $search }}</strong>" —
                <strong>{{ $umkms->total() }}</strong> UMKM ditemukan
            </p>
        @endif
    </div>
</section>

<section class="section py-6 max-[640px]:py-4">
    <div class="container">
        <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3 gap-[18px] min-w-0 max-[640px]:gap-3.5">
            @forelse ($umkms as $umkm)
                <a data-aos="fade-up" class="card umkm-card" href="{{ route('umkm.show', $umkm) }}">
                    <div class="media relative h-[215px] max-[640px]:h-[184px] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_img]:saturate-[.9] [&_img]:brightness-[.84]">
                        <img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : 'https://placehold.co/700x480/e4f3e5/1b4332?text=' . urlencode($umkm->nama) }}" alt="{{ $umkm->nama }}">
                        @if ($umkm->kategori)<span class="badge absolute left-4 top-4">{{ $umkm->kategori }}</span>@endif
                    </div>
                    <div class="card-body p-[var(--panel-padding)]">
                        <h3>{{ $umkm->nama }}</h3>
                        <p class="meta">{{ $umkm->pemilik ?: 'Pemilik UMKM' }}{{ $umkm->alamat ? ' · ' . $umkm->alamat : '' }}</p>
                        <p class="mt-[10px]">{{ $umkm->deskripsi ?: 'Usaha lokal dari warga desa.' }}</p>
                        <span class="btn ghost mt-4 inline-flex text-[var(--primary)]">Lihat Profil -></span>
                    </div>
                </a>
            @empty
                <div class="card p-8 text-center text-[var(--muted)] min-[641px]:col-span-2 min-[961px]:col-span-3">
                    @if ($search)
                        <i class="fa-solid fa-magnifying-glass text-3xl mb-3 text-[var(--primary)] block"></i>
                        <p class="font-bold text-[var(--ink)]">Tidak ada UMKM yang cocok</p>
                        <p class="text-sm mt-1 mb-4">Coba kata kunci yang berbeda.</p>
                        <a href="{{ route('umkm.index') }}" class="btn ghost inline-flex items-center gap-1.5 text-sm px-4 py-2">
                            <i class="fa-solid fa-xmark"></i> Lihat Semua UMKM
                        </a>
                    @else
                        Belum ada UMKM aktif yang ditampilkan.
                    @endif
                </div>
            @endforelse
        </div>
        @if ($umkms->hasPages())
            <div class="mt-8">{{ $umkms->links() }}</div>
        @endif
    </div>
</section>
@endsection
