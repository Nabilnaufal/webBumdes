@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Produk UMKM - Admin' : 'Tambah Produk UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
  <a href="{{ route('admin.umkm.show', $umkm ?? 'kopi-lereng-sukamaju') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke Detail UMKM
  </a>
  <strong><i class="fa-solid fa-box-open me-1"></i> {{ isset($product) ? 'Edit Produk' : 'Tambah Produk UMKM' }}</strong>
</header>
@endsection

@section('content')
<div class="card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
  <!-- Banner Pemilik UMKM -->
  <div class="mb-6 p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-lg">
        <i class="fa-solid fa-store"></i>
      </div>
      <div>
        <p class="text-xs text-emerald-800 font-bold uppercase tracking-wider">Menambahkan Produk Untuk UMKM:</p>
        <h3 class="text-base font-extrabold text-emerald-950">Kopi Lereng Sukamaju</h3>
      </div>
    </div>
    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-white border border-emerald-200 text-emerald-800">
      Kategori: Kuliner
    </span>
  </div>

  <div class="kicker">Katalog Produk</div>
  <h1 class="text-2xl font-extrabold" style="color:var(--ink)">{{ isset($product) ? 'Edit Informasi Produk' : 'Tambah Produk Baru' }}</h1>
  <p class="mt-1 text-sm mb-6" style="color:var(--muted)">Isi detail informasi produk yang akan ditampilkan pada katalog publik UMKM ini.</p>

  <form>
    <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">

      <!-- Nama Produk -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-box me-1 text-[var(--muted)]"></i> Nama Produk</label>
        <input class="input" placeholder="Contoh: Kopi Arabika Gayo 250g" value="{{ isset($product) ? 'Kopi Arabika Gayo (250g)' : '' }}">
      </div>

      <!-- Kategori Produk -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-tag me-1 text-[var(--muted)]"></i> Kategori Produk</label>
        <select class="select">
          <option selected>Minuman / Biji Kopi</option>
          <option>Makanan / Makanan Ringan</option>
          <option>Kerajinan Tangan</option>
          <option>Pakaian / Tekstil</option>
          <option>Jasa / Lainnya</option>
        </select>
      </div>

      <!-- Harga -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-rupiah-sign me-1 text-[var(--muted)]"></i> Harga Produk (Rp)</label>
        <input class="input" placeholder="Contoh: 85000" value="{{ isset($product) ? '85000' : '' }}">
      </div>

      <!-- Satuan / Ukuran -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-scale-balanced me-1 text-[var(--muted)]"></i> Satuan / Ukuran</label>
        <input class="input" placeholder="Contoh: 250 gram / pcs / botol / paket" value="{{ isset($product) ? '250 gram' : '' }}">
      </div>

      <!-- Status Produk -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-toggle-on me-1 text-[var(--muted)]"></i> Status Ketersediaan</label>
        <select class="select">
          <option selected>Tampil (Tersedia)</option>
          <option>Draft (Disembunyikan)</option>
          <option>Stok Habis</option>
        </select>
      </div>

      <!-- Urutan Tampil -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-arrow-down-1-9 me-1 text-[var(--muted)]"></i> Urutan Prioritas Tampil</label>
        <input class="input" type="number" value="1">
      </div>

      <!-- Foto Produk -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Produk</label>
        <input class="input" type="file">
        <div class="map !min-h-[140px] mt-3 flex flex-col items-center justify-center gap-2 text-[var(--muted)] border border-dashed border-[var(--line)] rounded-2xl bg-white/50 p-4">
          <i class="fa-solid fa-cloud-arrow-up text-3xl text-[var(--primary)]"></i>
          <span class="text-sm font-semibold">Unggah foto produk berkualitas tinggi (Format: JPG, PNG, WEBP — Max 2MB)</span>
        </div>
      </div>

      <!-- Deskripsi Produk -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi & Keunggulan Produk</label>
        <textarea class="textarea" placeholder="Tuliskan komposisi, rasa, varian, kemasan, atau cara penyimpanan...">{{ isset($product) ? 'Kopi arabika murni khas lereng gunung ' . ($setting->nama_desa ?? 'Sukamaju') . ' dengan aroma floral yang harum.' : '' }}</textarea>
      </div>

      <!-- Checkbox Unggulan Beranda -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-star me-1 text-[var(--muted)]"></i> Produk Unggulan Beranda</label>
        <select class="select">
          <option selected>Ya — Tampilkan di Beranda Publik sebagai Produk Pilihan</option>
          <option>Tidak — Hanya Tampil di Halaman UMKM Ini</option>
        </select>
      </div>

    </div>

    <div class="actions flex items-center gap-3 mt-7">
      <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.umkm.show', $umkm ?? 'kopi-lereng-sukamaju') }}">
        <i class="fa-solid fa-xmark"></i> Batal
      </a>
      <button class="btn flex items-center gap-2" type="button">
        <i class="fa-solid fa-floppy-disk"></i>
        <span>{{ isset($product) ? 'Simpan Perubahan Produk' : 'Simpan Produk Baru' }}</span>
      </button>
    </div>
  </form>
</div>
@endsection

