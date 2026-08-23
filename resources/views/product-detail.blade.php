@extends('layouts.public')

@section('title', ($product->nama ?? 'Detail Produk') . ' — ' . ($umkm->nama ?? 'UMKM'))
@section('active', 'umkm')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('umkm.show', $umkm) }}">{{ $umkm->nama }}</a> / {{ $product->nama }}
</div>

<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-[22px] min-[641px]:gap-[30px]">
        <div>
            <div class="photo rounded-2xl overflow-hidden border bg-white" style="border-color:var(--line); width: 100%;" data-aos="zoom-in">
                <img src="{{ $product->foto ? asset('storage/' . $product->foto) : 'https://placehold.co/1000x780/d9ead5/1b4332?text=' . urlencode($product->nama) }}" alt="{{ $product->nama }}" style="display: block; width: 100%; height: auto;">
            </div>
        </div>
        <aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static">
            @if ($product->kategori)
                <span class="badge">{{ $product->kategori }}</span>
            @endif
            <h1 class="mt-[16px] text-2xl font-extrabold">{{ $product->nama }}</h1>
            <p class="price !text-[1.8rem] mt-[18px] font-extrabold text-[var(--primary)]">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
                @if ($product->satuan)
                    <span class="text-sm font-normal text-[var(--muted)]">/ {{ $product->satuan }}</span>
                @endif
            </p>
            <p class="mt-[18px] text-[var(--muted)] leading-relaxed">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>

            <div data-aos="fade-up" class="card card-body mt-[24px] p-[var(--panel-padding)]">
                <h3>Diproduksi oleh</h3>
                <p class="mt-[8px] font-bold text-lg text-[var(--ink)]">{{ $umkm->nama }}</p>
                <p class="text-xs text-[var(--muted)] mt-1"><i class="fa-solid fa-user me-1"></i> Pemilik: {{ $umkm->pemilik ?: '-' }}</p>
                @if ($umkm->kontak)
                    <a class="btn mt-[18px] w-full flex items-center justify-center gap-2" href="https://wa.me/{{ preg_replace('/\D+/', '', $umkm->kontak) }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->nama) }}" target="_blank" rel="noreferrer">
                        <i class="fa-brands fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                @endif
            </div>
        </aside>
    </div>
</section>
@endsection
