@extends('layouts.public')

@section('title', $product->nama . ' - Bumdes Marindal 2')
@section('active', 'bumdes-products')

@section('content')
<div class="container breadcrumb pt-8 pb-2 text-sm text-[var(--muted)]"><a href="{{ route('bumdes-products.index') }}">Produk Bumdes</a> / {{ $product->nama }}</div>
<section class="section py-14 max-[640px]:py-10">
    <div class="container mx-auto grid max-w-[1180px] grid-cols-1 items-start gap-8 min-[961px]:grid-cols-[minmax(0,1fr)_320px]">
        <div class="photo bumdes-product-photo flex aspect-[4/3] w-full max-w-[720px] items-center justify-center justify-self-center overflow-hidden rounded-2xl border bg-white p-3 max-[640px]:p-2" style="border-color:var(--line); min-height:0; background:#fff">
            <img src="{{ $product->foto ? asset('storage/' . $product->foto) : 'https://placehold.co/1000x780/d9ead5/1b4332?text=' . urlencode($product->nama) }}" alt="{{ $product->nama }}" class="h-full w-full object-contain">
        </div>
        <aside class="self-start rounded-2xl border bg-white p-6 max-[640px]:p-5" style="border-color:var(--line); box-shadow:var(--shadow)">
            @if($product->kategori)<span class="badge">{{ $product->kategori }}</span>@endif
            <h1 class="mt-4 text-3xl font-extrabold leading-tight max-[640px]:text-2xl">{{ $product->nama }}</h1>
            <p class="mt-4 text-2xl font-extrabold leading-tight text-[var(--primary)]">Rp {{ number_format($product->harga, 0, ',', '.') }} @if($product->satuan)<span class="text-sm font-normal text-[var(--muted)]">/ {{ $product->satuan }}</span>@endif</p>
            <div class="mt-6 border-t pt-5" style="border-color:var(--line)">
                <h2 class="text-sm font-extrabold uppercase tracking-wide text-[var(--muted)]">Tentang produk</h2>
                <p class="mt-2 text-[var(--muted)] leading-relaxed">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
            </div>
            <div class="mt-6 rounded-xl bg-[rgba(35,107,56,0.08)] p-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[var(--muted)]">Dikelola oleh</h3>
                <p class="mt-1 font-bold text-lg text-[var(--ink)]">{{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}</p>
                <p class="text-xs text-[var(--muted)] mt-1"><i class="fa-solid fa-building-columns me-1"></i> Unit Usaha Desa</p>
                @php
                    $rawPhone = $setting->telepon ?? '08123456789';
                    $phone = preg_replace('/[^0-9]/', '', $rawPhone);
                    if (str_starts_with($phone, '0')) {
                        $phone = '62' . substr($phone, 1);
                    }
                @endphp
                <a class="btn mt-4 w-full flex items-center justify-center gap-2" href="https://wa.me/{{ $phone }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->nama . ' dari ' . ($setting->nama_desa ?? 'Bumdes Marindal 2')) }}" target="_blank" rel="noreferrer">
                    <i class="fa-brands fa-whatsapp"></i> Pesan via WhatsApp
                </a>
            </div>
        </aside>
    </div>
</section>
@endsection
