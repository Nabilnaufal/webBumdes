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

        <form method="GET" action="{{ route('bumdes-products.index') }}" class="mb-7 flex flex-wrap items-center gap-3 max-[640px]:flex-col max-[640px]:items-stretch">
            <div class="relative min-w-[220px] flex-1">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 z-10 -translate-y-1/2 text-sm text-[var(--muted)]"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau kategori produk..." class="input !pl-10 w-full" autocomplete="off">
            </div>
            <button type="submit" class="btn flex items-center gap-2 rounded-xl px-5 py-3 text-sm"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            @if ($search)
                <a href="{{ route('bumdes-products.index') }}" class="btn ghost flex items-center gap-1.5 rounded-xl px-4 py-3 text-sm"><i class="fa-solid fa-xmark"></i> Reset</a>
            @endif
        </form>

        @if ($search)
            <p class="mb-5 text-sm" style="color:var(--muted)">Menampilkan <strong>{{ $products->total() }}</strong> produk untuk "<strong style="color:var(--ink)">{{ $search }}</strong>".</p>
        @endif

        <div class="grid grid-cols-2 gap-3 min-[641px]:grid-cols-3 min-[1100px]:grid-cols-4 min-[641px]:gap-5">
            @forelse ($products as $product)
                <a class="card product-card" href="{{ route('bumdes-products.show', $product) }}">
                    <div class="product-media media relative aspect-square w-full overflow-hidden">
                        <img class="h-full w-full object-cover" src="{{ $product->foto ? asset('storage/' . $product->foto) : 'https://placehold.co/800x560/d9ead5/1b4332?text=' . urlencode($product->nama) }}" alt="{{ $product->nama }}">
                        @if ($product->kategori)
                            <span class="badge absolute left-2 top-2 px-2 py-1 text-[10px] min-[641px]:left-4 min-[641px]:top-4 min-[641px]:px-3 min-[641px]:text-xs">{{ $product->kategori }}</span>
                        @endif
                    </div>
                    <div class="product-body card-body p-3 min-[641px]:p-4">
                        <h2 class="product-title line-clamp-2 text-sm font-extrabold min-[641px]:text-base">{{ $product->nama }}</h2>
                        <p class="product-price mt-2 font-bold text-[var(--primary)]">Rp {{ number_format($product->harga, 0, ',', '.') }}{{ $product->satuan ? ' / ' . $product->satuan : '' }}</p>
                        @if ($product->deskripsi)
                            <p class="product-description mt-2 text-sm text-[var(--muted)]">{{ \Str::limit($product->deskripsi, 100) }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="card col-span-2 p-8 text-center text-[var(--muted)] min-[641px]:col-span-3 min-[1100px]:col-span-4">
                    <i class="fa-solid fa-box-open mb-2 block text-3xl text-[var(--primary)]"></i>
                    @if ($search)
                        <p class="font-bold text-[var(--ink)]">Produk tidak ditemukan</p>
                        <p class="mt-1 mb-4 text-sm">Coba gunakan kata kunci yang berbeda.</p>
                        <a href="{{ route('bumdes-products.index') }}" class="btn ghost inline-flex items-center gap-1.5 text-sm"><i class="fa-solid fa-xmark"></i> Lihat Semua Produk</a>
                    @else
                        Belum ada produk Bumdes yang ditampilkan.
                    @endif
                </div>
            @endforelse
        </div>
        @if ($products->hasPages())
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </div>
</section>
@endsection
