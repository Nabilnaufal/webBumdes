@extends('layouts.public')

@section('title', 'Produk Bumdes Marindal 2')
@section('active', 'bumdes-products')

@section('content')
<div class="container breadcrumb pt-8 pb-2 text-sm text-[var(--muted)]"><a href="{{ route('home') }}">Home</a> / Produk Bumdes</div>
<section class="section py-14 max-[640px]:py-10">
    <div class="container mx-auto max-w-[1180px]">
        <div class="mb-8 max-w-2xl">
            <div class="kicker">Katalog Bumdes</div>
            <h1 class="mt-2 text-3xl font-extrabold">Produk Bumdes Marindal 2</h1>
            <p class="mt-3 text-[var(--muted)]">Temukan produk yang dikelola dan ditawarkan oleh Bumdes Marindal 2.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3">
            @forelse ($products as $product)
                <a class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('bumdes-products.show', $product) }}">
                    <div class="media relative h-[220px] w-full overflow-hidden">
                        <img class="h-full w-full object-cover" src="{{ $product->foto ? asset('storage/' . $product->foto) : 'https://placehold.co/800x560/d9ead5/1b4332?text=' . urlencode($product->nama) }}" alt="{{ $product->nama }}">
                        @if ($product->kategori)
                            <span class="badge absolute left-4 top-4">{{ $product->kategori }}</span>
                        @endif
                    </div>
                    <div class="card-body p-[var(--panel-padding)]">
                        <h2 class="text-lg font-extrabold">{{ $product->nama }}</h2>
                        <p class="mt-2 font-bold text-[var(--primary)]">Rp {{ number_format($product->harga, 0, ',', '.') }}{{ $product->satuan ? ' / ' . $product->satuan : '' }}</p>
                        @if ($product->deskripsi)
                            <p class="mt-2 text-sm text-[var(--muted)]">{{ \Str::limit($product->deskripsi, 100) }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="card p-8 text-center text-[var(--muted)] min-[641px]:col-span-2 min-[961px]:col-span-3">Belum ada produk Bumdes yang ditampilkan.</div>
            @endforelse
        </div>
        @if ($products->hasPages())
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </div>
</section>
@endsection
