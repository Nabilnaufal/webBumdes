@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Produk UMKM - Admin' : 'Tambah Produk UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
  <a href="{{ route('admin.umkm.show', $umkm) }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke Detail UMKM
  </a>
  <strong><i class="fa-solid fa-box-open me-1"></i> {{ isset($product) ? 'Edit Produk' : 'Tambah Produk UMKM' }}</strong>
</header>
@endsection

@section('content')
<div class="w-full card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
  <!-- Banner Pemilik UMKM -->
  <div class="mb-6 p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 flex items-center justify-between gap-4 flex-wrap">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-lg">
        <i class="fa-solid fa-store"></i>
      </div>
      <div>
        <p class="text-xs text-emerald-800 font-bold uppercase tracking-wider">Menambahkan Produk Untuk UMKM:</p>
        <h3 class="text-base font-extrabold text-emerald-950">{{ $umkm->nama }}</h3>
      </div>
    </div>
    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-white border border-emerald-200 text-emerald-800">
      Kategori: {{ $umkm->kategori ?: 'UMKM' }}
    </span>
  </div>

  <div class="kicker">Katalog Produk</div>
  <h1 class="text-2xl font-extrabold" style="color:var(--ink)">{{ isset($product) ? 'Edit Informasi Produk' : 'Tambah Produk Baru' }}</h1>
  <p class="mt-1 text-sm mb-6" style="color:var(--muted)">Isi detail informasi produk yang akan ditampilkan pada katalog publik UMKM ini.</p>

  @if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
      <strong class="font-bold">Terjadi kesalahan:</strong>
      <ul class="mt-1 list-disc list-inside">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ isset($product) ? route('admin.products.update', [$umkm, $product]) : route('admin.products.store', $umkm) }}" enctype="multipart/form-data">
    @csrf
    @if (isset($product))
      @method('PUT')
    @endif

    <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">

      <!-- Nama Produk -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-box me-1 text-[var(--muted)]"></i> Nama Produk <span class="text-red-500">*</span></label>
        <input class="input" name="nama" placeholder="Contoh: Kopi Arabika Gayo 250g" value="{{ old('nama', $product->nama ?? '') }}" required>
      </div>

      <!-- Kategori Produk -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-tag me-1 text-[var(--muted)]"></i> Kategori Produk</label>
        <select class="select" name="kategori">
          @php $cat = old('kategori', $product->kategori ?? ''); @endphp
          <option value="Minuman" {{ $cat === 'Minuman' ? 'selected' : '' }}>Minuman</option>
          <option value="Makanan / Makanan Ringan" {{ $cat === 'Makanan / Makanan Ringan' ? 'selected' : '' }}>Makanan / Makanan Ringan</option>
          <option value="Kerajinan Tangan" {{ $cat === 'Kerajinan Tangan' ? 'selected' : '' }}>Kerajinan Tangan</option>
          <option value="Pakaian / Tekstil" {{ $cat === 'Pakaian / Tekstil' ? 'selected' : '' }}>Pakaian / Tekstil</option>
          <option value="Jasa / Lainnya" {{ $cat === 'Jasa / Lainnya' ? 'selected' : '' }}>Jasa / Lainnya</option>
        </select>
      </div>

      <!-- Harga -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-rupiah-sign me-1 text-[var(--muted)]"></i> Harga Produk (Rp) <span class="text-red-500">*</span></label>
        <input class="input" type="number" min="0" name="harga" placeholder="Contoh: 85000" value="{{ old('harga', $product->harga ?? '') }}" required>
      </div>

      <!-- Satuan / Ukuran -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-scale-balanced me-1 text-[var(--muted)]"></i> Satuan / Ukuran</label>
        <input class="input" name="satuan" placeholder="Contoh: 250 gram / pcs / botol / paket" value="{{ old('satuan', $product->satuan ?? '') }}">
      </div>

      <!-- Status Produk -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-toggle-on me-1 text-[var(--muted)]"></i> Status Ketersediaan</label>
        <select class="select" name="status">
          @php $st = old('status', $product->status ?? 'Tampil'); @endphp
          <option value="Tampil" {{ $st === 'Tampil' ? 'selected' : '' }}>Tampil (Tersedia)</option>
          <option value="Draft" {{ $st === 'Draft' ? 'selected' : '' }}>Draft (Disembunyikan)</option>
          <option value="Stok Habis" {{ $st === 'Stok Habis' ? 'selected' : '' }}>Stok Habis</option>
        </select>
      </div>

      <!-- Urutan Tampil -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-arrow-down-1-9 me-1 text-[var(--muted)]"></i> Urutan Prioritas Tampil</label>
        <input class="input" type="number" min="1" name="urutan" value="{{ old('urutan', $product->urutan ?? 1) }}">
      </div>

      <!-- Foto Produk dengan Pratinjau Langsung -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Produk</label>
        <div class="flex items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50" style="border-color:var(--line)">
          <div class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0">
            <img id="product-preview" src="{{ isset($product) && $product->foto ? asset('storage/' . $product->foto) : '' }}" class="preview-img w-full h-full object-cover {{ isset($product) && $product->foto ? '' : 'hidden' }}">
            <i id="product-placeholder" class="fa-solid fa-image text-3xl text-slate-300 placeholder-box {{ isset($product) && $product->foto ? 'hidden' : '' }}"></i>
          </div>
          <div class="text-xs text-[var(--muted)]">
            <p class="font-bold text-[var(--ink)] mb-1">Pratinjau Foto Produk</p>
            <p>Pilih foto produk berkualitas tinggi (JPG, PNG, WEBP — Maksimal 2MB).</p>
          </div>
        </div>
        <input class="input" type="file" name="foto" accept="image/*" data-preview="#product-preview" data-placeholder="#product-placeholder">
      </div>

      <!-- Deskripsi Produk -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi & Keunggulan Produk</label>
        <textarea class="textarea" name="deskripsi" placeholder="Tuliskan komposisi, rasa, varian, kemasan, atau cara penyimpanan...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
      </div>

      <!-- Checkbox Unggulan Beranda -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-star me-1 text-[var(--muted)]"></i> Produk Unggulan Beranda</label>
        <select class="select" name="tampil_beranda">
          @php $tb = old('tampil_beranda', $product->tampil_beranda ?? false); @endphp
          <option value="1" {{ $tb ? 'selected' : '' }}>Ya — Tampilkan di Beranda Publik sebagai Produk Pilihan</option>
          <option value="0" {{ !$tb ? 'selected' : '' }}>Tidak — Hanya Tampil di Halaman UMKM Ini</option>
        </select>
      </div>

    </div>

    <div class="actions flex items-center gap-3 mt-7">
      <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.umkm.show', $umkm) }}">
        <i class="fa-solid fa-xmark"></i> Batal
      </a>
      <button class="btn flex items-center gap-2" type="submit">
        <i class="fa-solid fa-floppy-disk"></i>
        <span>{{ isset($product) ? 'Simpan Perubahan Produk' : 'Simpan Produk Baru' }}</span>
      </button>
    </div>
  </form>
</div>
@endsection
