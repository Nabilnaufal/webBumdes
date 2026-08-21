@extends('layouts.public')

@section('title', 'Unit Desa - ' . ($setting->nama_desa ?? 'Desa Sukamaju'))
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
    <div class="container grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3 gap-[22px] min-w-0 max-[640px]:gap-4">
        @forelse ($units as $unit)
            <a data-aos="fade-up" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', $unit) }}">
                <div class="media relative h-[210px] w-full overflow-hidden">
                    <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105" src="{{ $unit->foto ? asset('storage/' . $unit->foto) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $unit->nama }}">
                    @if ($unit->kategori)
                        <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">{{ $unit->kategori }}</span>
                    @endif
                </div>
                <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                    <div>
                        <h3 class="text-xl font-bold text-[var(--ink)]">{{ $unit->nama }}</h3>
                        @if ($unit->penanggung_jawab)
                            <p class="mt-1 text-xs font-semibold text-[var(--muted)]">Penanggung jawab: {{ $unit->penanggung_jawab }}</p>
                        @endif
                        <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">{{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}</p>
                    </div>
                    <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail -&gt;</span>
                </div>
            </a>
        @empty
            <div class="card p-8 text-center text-[var(--muted)] min-[641px]:col-span-2 min-[961px]:col-span-3">
                Belum ada unit desa aktif.
            </div>
        @endforelse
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
