@extends('layouts.public')

@section('title', 'Berita Bumdesa — ' . ($setting->nama_desa ?? 'Bumdes Desa Marindal'))
@section('active', 'agenda')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('home') }}">Home</a> / Berita Bumdesa
</div>

<section class="page-hero" data-aos="fade-up">
    <div class="container">
        <div class="kicker">Informasi Bumdes</div>
        <h1>Berita Bumdesa {{ $setting->nama_desa ?? 'Bumdes Desa Marindal' }}</h1>
        <p>Informasi terbaru tentang penjualan produk, stok, dan perkembangan usaha Bumdes serta UMKM mitra.</p>
    </div>
</section>

<section class="py-6 max-[640px]:py-4">
    <div class="container">
        <form method="GET" action="{{ route('agenda.index') }}" class="flex flex-wrap items-center gap-3 max-[640px]:flex-col max-[640px]:items-stretch">
            <div class="relative min-w-[220px] flex-1">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 z-10 -translate-y-1/2 text-sm text-[var(--muted)]"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari informasi Bumdes..." class="input !pl-10 w-full" autocomplete="off">
            </div>
            <button type="submit" class="btn flex items-center gap-2 rounded-xl px-5 py-3 text-sm"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            @if ($search)
                <a href="{{ route('agenda.index') }}" class="btn ghost flex items-center gap-1.5 rounded-xl px-4 py-3 text-sm"><i class="fa-solid fa-xmark"></i> Hapus</a>
            @endif
        </form>

        @if ($search)
            <p class="mt-3 text-sm" style="color:var(--muted)">Menampilkan <strong>{{ $agendas->total() }}</strong> berita untuk "<strong style="color:var(--ink)">{{ $search }}</strong>".</p>
        @endif
    </div>
</section>

<section class="section py-6 max-[640px]:py-4">
    <div class="container">
        @if ($agendas->isEmpty())
            <div class="card rounded-2xl border bg-white p-8 text-center text-[var(--muted)]" style="border-color:var(--line)">
                <i class="fa-solid fa-newspaper mb-2 block text-3xl text-[var(--primary)]"></i>
                @if ($search)
                    <p class="font-bold text-[var(--ink)]">Informasi tidak ditemukan</p>
                    <p class="mt-1 mb-4 text-sm">Coba gunakan kata kunci yang berbeda.</p>
                    <a href="{{ route('agenda.index') }}" class="btn ghost inline-flex items-center gap-1.5 text-sm"><i class="fa-solid fa-xmark"></i> Lihat Semua Berita</a>
                @else
                    Belum ada informasi Bumdes yang dipublikasikan.
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3">
                @foreach ($agendas as $i => $ag)
                    <article data-aos="fade-up" data-aos-delay="{{ $i * 100 }}" class="news-card">
                        <div class="news-media relative h-[220px] overflow-hidden bg-slate-900/10 min-[641px]:h-[250px]">
                            <img class="h-full w-full object-cover" src="{{ $ag->foto ? asset('storage/' . $ag->foto) : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $ag->judul }}">
                        </div>
                        <div class="news-body relative flex min-h-[280px] flex-1 flex-col bg-[#e7f1ef] px-5 pb-[92px] pt-5 min-[641px]:px-7 min-[641px]:pb-[98px] min-[641px]:pt-6">
                            <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-[var(--primary)]">
                                <i class="fa-regular fa-calendar"></i>
                                {{ $ag->created_at?->translatedFormat('d F Y') }}
                            </p>
                            <h2 class="news-title line-clamp-2 text-xl font-extrabold leading-tight text-[#526368] min-[641px]:text-2xl">{{ $ag->judul }}</h2>
                            <p class="news-excerpt mt-3 line-clamp-4 text-sm leading-relaxed text-[#263638] min-[641px]:text-base">{{ \Str::limit($ag->deskripsi, 180) }}</p>
                            <div class="news-date absolute bottom-0 right-0 flex min-h-[76px] min-w-[105px] flex-col items-center justify-center rounded-tl-2xl bg-[#45b88e] px-4 py-3 text-center text-white min-[641px]:min-h-[84px] min-[641px]:min-w-[116px]">
                                <span class="text-xl font-extrabold leading-none min-[641px]:text-2xl">{{ $ag->created_at?->translatedFormat('d M') }}</span>
                                <span class="mt-1 text-sm font-bold leading-none min-[641px]:text-base">{{ $ag->created_at?->translatedFormat('Y') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($agendas->hasPages())
                <div class="mt-8">{{ $agendas->links() }}</div>
            @endif
        @endif
    </div>
</section>

<section class="section tight py-[66px] max-[640px]:py-[42px]">
    <div class="container">
        <div class="cta" data-aos="fade-up">
            <div class="kicker !text-[#d9ecff]">Punya informasi?</div>
            <h2>Bagikan kabar usaha kepada warga.</h2>
            <p class="mt-3.5">Hubungi pengurus Bumdes untuk menyampaikan informasi penjualan produk atau perkembangan usaha yang ingin dipublikasikan.</p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a class="btn secondary" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->telepon ?? '628123456789') }}" target="_blank" rel="noreferrer">Hubungi via WhatsApp</a>
            </div>
        </div>
    </div>
</section>
@endsection
