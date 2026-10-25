@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Produk Bumdes - Admin' : 'Tambah Produk Bumdes - Admin')
@section('active', 'bumdes-products')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.bumdes-products.index') }}" class="flex items-center gap-2 text-sm font-bold text-[var(--primary)]">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Produk Bumdes
        </a>
        <strong class="flex items-center gap-2">
            <i class="fa-solid fa-box-open"></i>
            Produk Bumdes
        </strong>
    </header>
@endsection

@section('content')
    <section class="card w-full max-w-6xl mx-auto p-6 min-[961px]:p-8">
        <div class="max-w-3xl">
            <div class="kicker">Katalog Bumdes</div>
            <h1 class="text-2xl font-extrabold" style="color:var(--ink)">
                {{ isset($product) ? 'Edit Produk Bumdes' : 'Tambah Produk Bumdes' }}
            </h1>
            <p class="mt-2 text-sm" style="color:var(--muted)">
                Kelola informasi produk yang akan ditampilkan pada halaman utama Bumdes.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="mt-7 grid grid-cols-1 gap-x-5 gap-y-5 min-[641px]:grid-cols-2" method="POST"
            action="{{ isset($product) ? route('admin.bumdes-products.update', $product) : route('admin.bumdes-products.store') }}"
            enctype="multipart/form-data">
            @csrf
            @if (isset($product))
                @method('PUT')
            @endif

            <div class="form-field">
                <label class="label" for="nama">Nama Produk <span class="text-red-500">*</span></label>
                <input id="nama" class="input" name="nama" value="{{ old('nama', $product->nama ?? '') }}" required>
            </div>
            <div class="form-field">
                <label class="label" for="kategori">Kategori</label>
                <input id="kategori" class="input" name="kategori" value="{{ old('kategori', $product->kategori ?? '') }}">
            </div>
            <div class="form-field">
                <label class="label" for="harga">Harga (Rp) <span class="text-red-500">*</span></label>
                <input id="harga" class="input" type="number" min="0" name="harga" value="{{ old('harga', $product->harga ?? 0) }}" required>
            </div>
            <div class="form-field">
                <label class="label" for="satuan">Satuan</label>
                <input id="satuan" class="input" name="satuan" value="{{ old('satuan', $product->satuan ?? '') }}">
            </div>
            <div class="form-field">
                <label class="label" for="status">Status</label>
                <select id="status" class="select" name="status">
                    @foreach (['Tampil', 'Draft', 'Stok Habis'] as $item)
                        <option value="{{ $item }}" @selected(old('status', $product->status ?? 'Tampil') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field min-[641px]:col-span-2">
                <label class="label" for="foto">Foto Produk</label>
                <div class="flex flex-wrap items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50" style="border-color:var(--line)">
                    <div class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0" style="border-color:var(--line)">
                        <img id="bumdes-product-preview" src="{{ isset($product) && $product->foto ? asset('storage/' . $product->foto) : '' }}" class="preview-img w-full h-full object-cover {{ isset($product) && $product->foto ? '' : 'hidden' }}" alt="{{ $product->nama ?? 'Pratinjau produk Bumdes' }}">
                        <i id="bumdes-product-placeholder" class="fa-solid fa-image text-3xl text-slate-300 placeholder-box {{ isset($product) && $product->foto ? 'hidden' : '' }}"></i>
                    </div>
                    <div class="min-w-0 flex-1 text-xs text-[var(--muted)]">
                        <p class="font-bold text-[var(--ink)] mb-1">Pratinjau Foto Produk</p>
                        <p class="break-words">Pilih foto produk Bumdes (JPG, PNG, WEBP — Maksimal 2MB).</p>
                    </div>
                </div>
                <input id="foto" class="input" type="file" name="foto" accept="image/*" data-preview="#bumdes-product-preview" data-placeholder="#bumdes-product-placeholder">
            </div>
            <div class="form-field min-[641px]:col-span-2">
                <label class="label" for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" class="textarea" name="deskripsi" rows="5">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
            </div>
            <div class="flex flex-wrap items-center gap-3 border-t pt-6 min-[641px]:col-span-2" style="border-color:var(--line)">
                <a class="btn ghost" href="{{ route('admin.bumdes-products.index') }}">Batal</a>
                <button class="btn flex items-center gap-2" type="submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Produk
                </button>
            </div>
        </form>
    </section>
@endsection
