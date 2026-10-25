@extends('layouts.admin')

@section('title', 'Produk Bumdes - Admin')
@section('active', 'bumdes-products')
@section('topbar')<header class="admin-topbar"><a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-[var(--primary)]"><i class="fa-solid fa-arrow-left"></i> Dashboard</a><strong><i class="fa-solid fa-box-open me-1"></i> Produk Bumdes</strong></header>@endsection
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6"><div><div class="kicker">Katalog Bumdes</div><h1 class="text-2xl font-extrabold">Produk Bumdes Desa Marindal</h1><p class="mt-1 text-sm text-[var(--muted)]">Kelola produk yang tampil langsung di halaman utama.</p></div><a class="btn" href="{{ route('admin.bumdes-products.create') }}"><i class="fa-solid fa-plus"></i> Tambah Produk</a></div>
<form method="GET" class="mb-5 flex flex-wrap gap-3"><input class="input flex-1 min-w-[220px]" name="search" value="{{ $search }}" placeholder="Cari nama atau kategori..."><select class="select" name="status"><option value="">Semua Status</option>@foreach(['Tampil','Draft','Stok Habis'] as $item)<option value="{{ $item }}" @selected($status === $item)>{{ $item }}</option>@endforeach</select><button class="btn" type="submit"><i class="fa-solid fa-filter"></i> Terapkan</button></form>
<div class="card card-body">
    <div class="table-wrap overflow-x-auto">
        <table class="table w-full text-left">
        <thead>
            <tr class="border-b" style="border-color:var(--line)">
                <th class="p-3">Foto & Produk</th>
                <th class="p-3">Harga</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr class="border-b" style="border-color:var(--line)">
                    <td class="p-3 font-bold">
                        <div class="flex min-w-[220px] items-center gap-3">
                            @if ($product->foto)
                                <img src="{{ asset('storage/' . $product->foto) }}" alt="Foto {{ $product->nama }}" class="h-11 w-11 shrink-0 rounded-xl border object-cover" style="border-color:var(--line)">
                            @else
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border bg-emerald-50 text-[var(--primary)]" style="border-color:var(--line)">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div>{{ $product->nama }}</div>
                                <div class="text-xs text-[var(--muted)]">{{ $product->kategori ?: '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="p-3">{{ $product->status }}</td>
                    <td class="p-3 text-right whitespace-nowrap">
                        <a class="btn ghost !py-1 !px-2 text-xs" href="{{ route('admin.bumdes-products.edit', $product) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('admin.bumdes-products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn !py-1 !px-2 text-xs !bg-rose-600 !text-white" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-8 text-center text-[var(--muted)]">Belum ada produk Bumdes.</td></tr>
            @endforelse
        </tbody>
        </table>
    </div>
</div>
@if ($products->hasPages())
    <div class="mt-6">{{ $products->links() }}</div>
@endif
@endsection
