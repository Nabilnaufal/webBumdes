@extends('layouts.public')

@section('title', $umkm->nama . ' - UMKM')
@section('active', 'umkm')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]"><a href="{{ route('umkm.index') }}">UMKM</a> / {{ $umkm->nama }}</div>
<section class="section py-24 max-[640px]:py-[52px]"><div class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
    <div class="photo" data-aos="zoom-in"><img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : 'https://placehold.co/900x720/e4f3e5/1b4332?text=UMKM' }}" alt="{{ $umkm->nama }}"></div>
    <div>@if ($umkm->kategori)<span class="badge">{{ $umkm->kategori }}</span>@endif<h1 class="mt-[18px]">{{ $umkm->nama }}</h1><p class="mt-[18px]">{{ $umkm->deskripsi ?: 'Profil usaha lokal warga desa.' }}</p><div data-aos="fade-up" class="card card-body mt-[24px] p-[var(--panel-padding)]"><p><strong>Pemilik</strong><br>{{ $umkm->pemilik ?: '-' }}</p><p class="mt-[15px]"><strong>Alamat</strong><br>{{ $umkm->alamat ?: '-' }}</p>@if ($umkm->kontak)<a class="btn mt-[18px]" href="https://wa.me/{{ preg_replace('/\D+/', '', $umkm->kontak) }}" target="_blank" rel="noreferrer">WhatsApp</a>@endif</div></div>
</div></section>
<section class="section soft py-24 max-[640px]:py-[52px]"><div class="container"><div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6"><div><div class="kicker">Usaha lokal</div><h2>Dukung karya warga.</h2><p class="mt-3 max-w-[530px]">Hubungi pemilik untuk informasi produk, ketersediaan, dan pemesanan.</p></div><a class="btn ghost" href="{{ route('umkm.index') }}">Kembali ke UMKM</a></div></div></section>
@endsection
