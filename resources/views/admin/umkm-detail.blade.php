@extends('layouts.admin')

@section('title', 'Detail UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.umkm.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola UMKM
    </a>
    <strong><i class="fa-solid fa-store me-1"></i> Detail UMKM</strong>
</header>
@endsection

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="badge">{{ $umkm->kategori ?: 'UMKM' }}</span>
            <span class="badge {{ $umkm->status === 'Aktif' ? '!bg-emerald-100 !text-emerald-800 border-emerald-200' : '' }}">{{ $umkm->status }}</span>
        </div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">{{ $umkm->nama }}</h1>
        <p class="text-sm mt-1" style="color:var(--muted)">
            <i class="fa-solid fa-user me-1"></i> Pemilik: <strong>{{ $umkm->pemilik ?: '-' }}</strong> · 
            <i class="fa-solid fa-location-dot me-1"></i> Alamat: <strong>{{ $umkm->alamat ?: '-' }}</strong>
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn ghost text-xs flex items-center gap-1.5">
            <i class="fa-solid fa-pen-to-square"></i> Edit Profil UMKM
        </a>
        <form method="POST" action="{{ route('admin.umkm.destroy', $umkm) }}" onsubmit="return confirm('Hapus UMKM ini?');">
            @csrf 
            @method('DELETE')
            <button class="btn text-xs flex items-center gap-1.5" style="background:#dc2626;color:#fff" type="submit">
                <i class="fa-solid fa-trash-can"></i> Hapus UMKM
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 min-[961px]:grid-cols-3 gap-6 mb-8">
    <div class="min-[961px]:col-span-2 card p-5 rounded-2xl bg-white border" style="border-color:var(--line)">
        @if ($umkm->foto)
            <div class="relative h-[260px] rounded-xl overflow-hidden mb-4 border" style="border-color:var(--line)">
                <img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama }}" class="w-full h-full object-cover">
            </div>
        @endif
        <h3 class="font-bold text-base mb-1" style="color:var(--ink)"><i class="fa-solid fa-circle-info me-1 text-[var(--primary)]"></i> Tentang Usaha</h3>
        <p class="text-sm leading-relaxed" style="color:var(--muted)">{{ $umkm->deskripsi ?: 'Belum ada deskripsi usaha.' }}</p>
    </div>
    <div class="card p-5 rounded-2xl bg-white border" style="border-color:var(--line)">
        <h3 class="font-bold text-base border-b pb-3" style="border-color:var(--line);color:var(--ink)">
            <i class="fa-solid fa-address-card me-1 text-[var(--primary)]"></i> Informasi Tambahan
        </h3>
        <div class="space-y-3 text-sm mt-4">
            <div class="flex justify-between items-center py-1">
                <span style="color:var(--muted)">Kontak / WA</span>
                <strong>{{ $umkm->kontak ?: '-' }}</strong>
            </div>
            <div class="flex justify-between items-center py-1 border-t" style="border-color:var(--line)">
                <span style="color:var(--muted)">Jumlah Produk</span>
                <strong class="text-[var(--primary)] font-extrabold">{{ $umkm->products_count }} Produk</strong>
            </div>
        </div>
    </div>
</div>

<!-- Section Katalog / Daftar Produk -->
<div class="card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="kicker">Katalog Produk</div>
            <h2 class="text-xl font-extrabold" style="color:var(--ink)">Daftar Produk Usaha</h2>
            <p class="text-xs mt-0.5" style="color:var(--muted)">Kelola produk unggulan yang dijual oleh {{ $umkm->nama }}.</p>
        </div>
        <a href="{{ route('admin.products.create', $umkm) }}" class="btn flex items-center gap-2 text-xs">
            <i class="fa-solid fa-plus"></i> Tambah Produk
        </a>
    </div>

    @if ($products->isEmpty())
        <div class="p-8 text-center border border-dashed rounded-xl bg-slate-50/50" style="border-color:var(--line)">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-[var(--primary)] flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <p class="font-bold text-sm text-[var(--ink)]">Belum Ada Produk Ditambahkan</p>
            <p class="text-xs mt-1 mb-4" style="color:var(--muted)">Tambahkan produk usaha untuk menampilkan katalog produk UMKM ini pada portal publik.</p>
            <a href="{{ route('admin.products.create', $umkm) }}" class="btn ghost text-xs inline-flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i> Tambah Produk Pertama
            </a>
        </div>
    @else
        <div class="table-wrap overflow-auto">
            <table class="table w-full text-left border-collapse">
                <thead>
                    <tr class="border-b" style="border-color:var(--line)">
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Produk</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Kategori</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Harga</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Satuan</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Status</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Beranda</th>
                        <th class="py-3 px-4 text-xs uppercase text-right" style="color:var(--muted)">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="divide-color:var(--line)">
                    @foreach ($products as $product)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 font-bold">
                                <div class="flex items-center gap-3">
                                    @if ($product->foto)
                                        <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama }}" class="w-10 h-10 object-cover rounded-lg border">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-[var(--primary)] flex items-center justify-center font-bold text-sm border border-emerald-100">
                                            <i class="fa-solid fa-box"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-bold text-[var(--ink)]">{{ $product->nama }}</div>
                                        @if ($product->urutan)
                                            <div class="text-[11px] text-[var(--muted)]">Urutan: {{ $product->urutan }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-sm">{{ $product->kategori ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-sm font-extrabold text-emerald-800">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-sm">{{ $product->satuan ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-sm">
                                <span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full 
                                    {{ $product->status === 'Tampil' ? 'bg-green-600 text-white' : ($product->status === 'Stok Habis' ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-700') }}">
                                    {{ $product->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-sm">
                                @if ($product->tampil_beranda)
                                    <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <i class="fa-solid fa-star text-amber-500 text-[10px]"></i> Ya
                                    </span>
                                @else
                                    <span class="text-xs text-[var(--muted)]">Tidak</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.products.edit', [$umkm, $product]) }}" class="btn ghost !py-1 !px-2.5 !text-xs">
                                    <i class="fa-solid fa-pen me-1"></i> Edit
                                </a>
                                <form class="inline" method="POST" action="{{ route('admin.products.destroy', [$umkm, $product]) }}" onsubmit="return confirm('Hapus produk ini?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn !py-1 !px-2.5 !text-xs" style="background:#dc2626;color:#fff" type="submit">
                                        <i class="fa-solid fa-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="mt-6">{{ $products->links() }}</div>
        @endif
    @endif
</div>
@endsection
