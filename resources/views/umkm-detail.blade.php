@extends('layouts.public')

@section('title', $umkm->nama . ' - UMKM')
@section('active', 'umkm')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]"><a href="{{ route('umkm.index') }}">UMKM</a> / {{ $umkm->nama }}</div>
<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
        <div class="photo" data-aos="zoom-in">
            <img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : 'https://placehold.co/900x720/e4f3e5/1b4332?text=UMKM' }}" alt="{{ $umkm->nama }}">
        </div>
        <div>
            @if ($umkm->kategori)<span class="badge">{{ $umkm->kategori }}</span>@endif
            <h1 class="mt-[18px]">{{ $umkm->nama }}</h1>
            <p class="mt-[18px]">{{ $umkm->deskripsi ?: 'Profil usaha lokal warga desa.' }}</p>
            <div data-aos="fade-up" class="card card-body mt-[24px] p-[var(--panel-padding)]">
                <p><strong>Pemilik</strong><br>{{ $umkm->pemilik ?: '-' }}</p>
                <p class="mt-[15px]"><strong>Alamat</strong><br>{{ $umkm->alamat ?: '-' }}</p>
                @if ($umkm->kontak)
                    <a class="btn mt-[18px]" href="https://wa.me/{{ preg_replace('/\D+/', '', $umkm->kontak) }}" target="_blank" rel="noreferrer"><i class="fa-brands fa-whatsapp me-1"></i> Hubungi WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="section soft py-24 max-[640px]:py-[52px]">
    <div class="container">
        <div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6">
            <div>
                <div class="kicker">Katalog Produk</div>
                <h2>Dukung karya warga.</h2>
                <p class="mt-3 max-w-[530px]">Hubungi pemilik untuk informasi produk, ketersediaan, dan pemesanan.</p>
            </div>
            <a class="btn ghost" href="{{ route('umkm.index') }}">Kembali ke UMKM</a>
        </div>

        @if ($products->isEmpty())
            <div class="p-8 text-center text-[var(--muted)] card card-body">Belum ada produk yang ditampilkan untuk UMKM ini.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $prod)
                    <div class="card card-body p-[var(--panel-padding)] flex flex-col justify-between" data-aos="fade-up">
                        <div>
                            @if ($prod->foto)
                                <div class="h-48 rounded-xl overflow-hidden mb-4 border" style="border-color:var(--line)">
                                    <img src="{{ asset('storage/' . $prod->foto) }}" alt="{{ $prod->nama }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            @if ($prod->kategori)
                                <span class="badge mb-2 inline-block">{{ $prod->kategori }}</span>
                            @endif
                            <h3 class="font-extrabold text-lg">{{ $prod->nama }}</h3>
                            <p class="text-sm mt-2 text-[var(--muted)] line-clamp-2">{{ $prod->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t flex items-center justify-between gap-2" style="border-color:var(--line)">
                            <div>
                                <span class="text-xs text-[var(--muted)]">Harga</span>
                                <div class="font-extrabold text-base text-[var(--primary)]">Rp {{ number_format($prod->harga, 0, ',', '.') }} @if($prod->satuan)<span class="text-xs font-normal text-[var(--muted)]">/ {{ $prod->satuan }}</span>@endif</div>
                            </div>
                            <a href="{{ route('products.show', [$umkm, $prod]) }}" class="btn ghost !py-1.5 !px-3 !text-xs">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($products->hasPages())
                <div class="mt-8">{{ $products->links() }}</div>
            @endif
        @endif
    </div>
</section>
@endsection
