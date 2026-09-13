@extends('layouts.public')

@section('title', $product->nama . ' - Bumdes Desa Marindal')
@section('active', 'home')

@section('content')
<div class="container breadcrumb pt-8 pb-2 text-sm text-[var(--muted)]"><a href="{{ route('home') }}">Home</a> / {{ $product->nama }}</div>
<section class="section py-20 max-[640px]:py-12">
    <div class="container grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-8">
        <div class="photo rounded-2xl overflow-hidden border bg-white" style="border-color:var(--line)">
            <img src="{{ $product->foto ? asset('storage/' . $product->foto) : 'https://placehold.co/1000x780/d9ead5/1b4332?text=' . urlencode($product->nama) }}" alt="{{ $product->nama }}" class="w-full h-auto">
        </div>
        <aside class="self-start">
            @if($product->kategori)<span class="badge">{{ $product->kategori }}</span>@endif
            <h1 class="mt-4 text-3xl font-extrabold">{{ $product->nama }}</h1>
            <p class="mt-4 text-2xl font-extrabold text-[var(--primary)]">Rp {{ number_format($product->harga, 0, ',', '.') }} @if($product->satuan)<span class="text-sm font-normal text-[var(--muted)]">/ {{ $product->satuan }}</span>@endif</p>
            <p class="mt-5 text-[var(--muted)] leading-relaxed">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
            <div class="card card-body mt-6"><h3>Produk Bumdes Desa Marindal</h3><p class="mt-2 text-sm text-[var(--muted)]">Hubungi Bumdes untuk informasi ketersediaan dan pemesanan.</p></div>
        </aside>
    </div>
</section>
@endsection
