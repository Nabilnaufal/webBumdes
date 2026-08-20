@extends('layouts.admin')

@section('title', 'Detail UMKM — Admin')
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
<!-- Header Informasi UMKM -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full" style="background:rgba(47,107,58,.1);color:var(--primary)">
                Kuliner
            </span>
            <span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full" style="background:#16a34a;color:#fff">
                Aktif
            </span>
        </div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Kopi Lereng Sukamaju</h1>
        <p class="text-sm mt-1" style="color:var(--muted)">
            <i class="fa-solid fa-user me-1"></i> Pemilik: <strong>Andi Pratama</strong> · 
            <i class="fa-solid fa-location-dot me-1 ms-2"></i> Alamat: <strong>Dusun Mekar, RT 02 / RW 04</strong>
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.umkm.edit', 'kopi-lereng-sukamaju') }}" class="btn ghost text-xs flex items-center gap-1.5 py-2 px-3">
            <i class="fa-solid fa-pen-to-square"></i> Edit Profil UMKM
        </a>
        <button class="btn text-xs flex items-center gap-1.5 py-2 px-3" style="background:#dc2626;color:#fff" onclick="if(confirm('Hapus UMKM ini?')) alert('UMKM dihapus.');">
            <i class="fa-solid fa-trash"></i> Hapus UMKM
        </button>
    </div>
</div>

<!-- Grid 2 Kolom: Profil & Detail Info -->
<div class="grid grid-cols-1 min-[961px]:grid-cols-3 gap-6 mb-8">
    <!-- Sampul Foto & Deskripsi -->
    <div class="min-[961px]:col-span-2 card p-5 rounded-2xl bg-white border flex flex-col justify-between" style="border-color:var(--line)">
        <div class="relative h-[220px] rounded-xl overflow-hidden mb-4">
            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?q=80&w=1200&auto=format&fit=crop" 
                 alt="Foto Sampul UMKM" class="w-full h-full object-cover">
        </div>
        <div>
            <h3 class="font-bold text-base mb-1" style="color:var(--ink)">Tentang Usaha</h3>
            <p class="text-sm leading-relaxed" style="color:var(--muted)">
                Usaha olahan biji kopi asli lereng pegunungan {{ $setting->nama_desa ?? 'Desa Sukamaju' }}. Menghasilkan produk kopi bubuk arabika dan robusta pilihan serta varian drip bag praktis untuk kebutuhan sehari-hari warga maupun wisatawan.
            </p>
        </div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="card p-5 rounded-2xl bg-white border flex flex-col gap-4 justify-between" style="border-color:var(--line)">
        <h3 class="font-bold text-base border-b pb-3" style="border-color:var(--line);color:var(--ink)">
            <i class="fa-solid fa-circle-info me-1"></i> Informasi Tambahan
        </h3>
        
        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-1 border-b" style="border-color:var(--line)">
                <span style="color:var(--muted)">Tampil di Beranda:</span>
                <span class="font-bold text-emerald-600"><i class="fa-solid fa-check me-1"></i> Ya</span>
            </div>
            <div class="flex justify-between py-1 border-b" style="border-color:var(--line)">
                <span style="color:var(--muted)">Total Produk:</span>
                <span class="font-bold" style="color:var(--ink)">3 Produk</span>
            </div>
            <div class="flex justify-between py-1 border-b" style="border-color:var(--line)">
                <span style="color:var(--muted)">Kontak / WA:</span>
                <span class="font-bold" style="color:var(--ink)">0812-3456-7890</span>
            </div>
            <div class="flex justify-between py-1">
                <span style="color:var(--muted)">Tanggal Terdaftar:</span>
                <span class="font-bold" style="color:var(--ink)">12 Januari 2026</span>
            </div>
        </div>

        <a href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}" class="btn flex items-center justify-center gap-2 w-full mt-2">
            <i class="fa-solid fa-plus"></i> Tambah Produk Baru
        </a>
    </div>
</div>

<!-- Section Kelola Produk UMKM Ini -->
<div class="card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-extrabold" style="color:var(--ink)">Katalog Produk (3)</h2>
            <p class="text-sm mt-0.5" style="color:var(--muted)">Daftar produk yang dijual oleh Kopi Lereng Sukamaju.</p>
        </div>
        <a href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}" class="btn flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Produk
        </a>
    </div>

    <!-- Grid Produk -->
    <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[1024px]:grid-cols-3 gap-5">
        
        <!-- Produk 1 -->
        <div class="border rounded-xl overflow-hidden bg-white flex flex-col justify-between" style="border-color:var(--line)">
            <div class="relative h-[160px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=800&auto=format&fit=crop" 
                     alt="Kopi Arabika Gayo" class="w-full h-full object-cover">
                <span class="absolute top-2 right-2 text-xs font-bold px-2 py-0.5 rounded-full" style="background:#16a34a;color:#fff">
                    Tampil
                </span>
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <h4 class="font-bold text-base" style="color:var(--ink)">Kopi Arabika Gayo (250g)</h4>
                <p class="text-sm font-extrabold mt-1" style="color:var(--primary)">Rp85.000 <span class="text-xs font-normal" style="color:var(--muted)">/ pcs</span></p>
                <p class="text-xs mt-2 line-clamp-2 flex-1" style="color:var(--muted)">Kopi arabika murni khas lereng gunung {{ $setting->nama_desa ?? 'Sukamaju' }} dengan aroma floral yang harum dan cita rasa nikmat.</p>
            </div>
            <div class="flex items-center justify-between p-3 border-t bg-gray-50/50" style="border-color:var(--line)">
                <a href="{{ route('admin.products.edit', ['umkm' => 'kopi-lereng-sukamaju', 'product' => 'kopi-arabika-gayo']) }}" class="btn ghost !py-1 !px-2.5 !text-xs flex items-center gap-1">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <button class="btn !py-1 !px-2.5 !text-xs flex items-center gap-1" style="background:#dc2626;color:#fff" onclick="if(confirm('Hapus produk ini?')) alert('Produk dihapus.');">
                    <i class="fa-solid fa-trash"></i> Hapus
                </button>
            </div>
        </div>

        <!-- Produk 2 -->
        <div class="border rounded-xl overflow-hidden bg-white flex flex-col justify-between" style="border-color:var(--line)">
            <div class="relative h-[160px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=800&auto=format&fit=crop" 
                     alt="Drip Bag Coffee" class="w-full h-full object-cover">
                <span class="absolute top-2 right-2 text-xs font-bold px-2 py-0.5 rounded-full" style="background:#16a34a;color:#fff">
                    Tampil
                </span>
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <h4 class="font-bold text-base" style="color:var(--ink)">Drip Bag Coffee (10 Sachet)</h4>
                <p class="text-sm font-extrabold mt-1" style="color:var(--primary)">Rp55.000 <span class="text-xs font-normal" style="color:var(--muted)">/ kotak</span></p>
                <p class="text-xs mt-2 line-clamp-2 flex-1" style="color:var(--muted)">Kemasan praktis penyeduhan kopi tanpa ampas, cocok untuk kebutuhan kantor dan traveling.</p>
            </div>
            <div class="flex items-center justify-between p-3 border-t bg-gray-50/50" style="border-color:var(--line)">
                <a href="{{ route('admin.products.edit', ['umkm' => 'kopi-lereng-sukamaju', 'product' => 'drip-bag-coffee']) }}" class="btn ghost !py-1 !px-2.5 !text-xs flex items-center gap-1">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <button class="btn !py-1 !px-2.5 !text-xs flex items-center gap-1" style="background:#dc2626;color:#fff" onclick="if(confirm('Hapus produk ini?')) alert('Produk dihapus.');">
                    <i class="fa-solid fa-trash"></i> Hapus
                </button>
            </div>
        </div>

        <!-- Produk 3 -->
        <div class="border rounded-xl overflow-hidden bg-white flex flex-col justify-between" style="border-color:var(--line)">
            <div class="relative h-[160px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1587734195503-904fca47e0e9?q=80&w=800&auto=format&fit=crop" 
                     alt="Kopi Robusta House Blend" class="w-full h-full object-cover">
                <span class="absolute top-2 right-2 text-xs font-bold px-2 py-0.5 rounded-full" style="background:#94a3b8;color:#fff">
                    Stok Habis
                </span>
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <h4 class="font-bold text-base" style="color:var(--ink)">Kopi Robusta House Blend (500g)</h4>
                <p class="text-sm font-extrabold mt-1" style="color:var(--primary)">Rp95.000 <span class="text-xs font-normal" style="color:var(--muted)">/ pcs</span></p>
                <p class="text-xs mt-2 line-clamp-2 flex-1" style="color:var(--muted)">Racikan rasa manis karamel dan pait tebal robusta olahan petani {{ $setting->nama_desa ?? 'Sukamaju' }}.</p>
            </div>
            <div class="flex items-center justify-between p-3 border-t bg-gray-50/50" style="border-color:var(--line)">
                <a href="{{ route('admin.products.edit', ['umkm' => 'kopi-lereng-sukamaju', 'product' => 'kopi-robusta-house-blend']) }}" class="btn ghost !py-1 !px-2.5 !text-xs flex items-center gap-1">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </a>
                <button class="btn !py-1 !px-2.5 !text-xs flex items-center gap-1" style="background:#dc2626;color:#fff" onclick="if(confirm('Hapus produk ini?')) alert('Produk dihapus.');">
                    <i class="fa-solid fa-trash"></i> Hapus
                </button>
            </div>
        </div>

    </div>
</div>
@endsection
