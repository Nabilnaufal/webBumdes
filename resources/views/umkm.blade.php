@extends('layouts.public')

@section('title', 'UMKM Lokal - ' . ($setting->nama_desa ?? 'Desa Sukamaju'))
@section('active', 'umkm')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]"><a href="{{ route('home') }}">Home</a> / UMKM</div>
<section class="page-hero" data-aos="fade-up"><div class="container"><div class="kicker">Pasar warga</div><h1>UMKM {{ $setting->nama_desa ?? 'Sukamaju' }}</h1><p>Temukan usaha lokal, kenali pemiliknya, dan dukung karya dari desa.</p></div></section>
<section class="section py-24 max-[640px]:py-[52px]"><div class="container"><div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3 gap-[18px] min-w-0 max-[640px]:gap-3.5">
    @forelse ($umkms as $umkm)
        <a data-aos="fade-up" class="card umkm-card" href="{{ route('umkm.show', $umkm) }}">
            <div class="media relative h-[215px] max-[640px]:h-[184px] [&_img]:h-full [&_img]:w-full [&_img]:object-cover [&_img]:saturate-[.9] [&_img]:brightness-[.84]"><img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : 'https://placehold.co/700x480/e4f3e5/1b4332?text=UMKM' }}" alt="{{ $umkm->nama }}">@if ($umkm->kategori)<span class="badge absolute left-4 top-4">{{ $umkm->kategori }}</span>@endif</div>
            <div class="card-body p-[var(--panel-padding)]"><h3>{{ $umkm->nama }}</h3><p class="meta">{{ $umkm->pemilik ?: 'Pemilik UMKM' }}{{ $umkm->alamat ? ' · ' . $umkm->alamat : '' }}</p><p class="mt-[10px]">{{ $umkm->deskripsi ?: 'Usaha lokal dari warga desa.' }}</p><span class="btn ghost mt-4 inline-flex text-[var(--primary)]">Lihat Profil -&gt;</span></div>
        </a>
    @empty
        <div class="card p-8 text-center text-[var(--muted)] min-[641px]:col-span-2 min-[961px]:col-span-3">Belum ada UMKM aktif yang ditampilkan.</div>
    @endforelse
</div></div></section>
@endsection
