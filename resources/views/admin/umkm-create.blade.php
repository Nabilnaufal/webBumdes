@extends('layouts.admin')

@section('title', isset($umkm) ? 'Edit Profil UMKM - Admin' : 'Tambah UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
  <a href="{{ route('admin.umkm.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
  <strong><i class="fa-solid fa-store me-1"></i> {{ isset($umkm) ? 'Edit Profil UMKM' : 'Tambah UMKM Baru' }}</strong>
</header>
@endsection

@section('content')
<div class="card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
  <div class="kicker">Data Usaha</div>
  <h1 class="text-2xl font-extrabold" style="color:var(--ink)">{{ isset($umkm) ? 'Edit Profil UMKM' : 'Profil UMKM Baru' }}</h1>
  <p class="mt-1 text-sm" style="color:var(--muted)">Lengkapi data profil usaha UMKM mitra BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}.</p>

  <form class="mt-6">
    <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">

      <!-- Nama Usaha -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-store me-1 text-[var(--muted)]"></i> Nama Usaha</label>
        <input class="input" placeholder="Contoh: Kopi Lereng Sukamaju" value="{{ isset($umkm) ? 'Kopi Lereng Sukamaju' : '' }}">
      </div>

      <!-- Kategori -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-tag me-1 text-[var(--muted)]"></i> Kategori Usaha</label>
        <select class="select">
          <option>Pilih Kategori</option>
          <option selected>Kuliner</option>
          <option>Kerajinan</option>
          <option>Olahan Pangan</option>
          <option>Jasa</option>
        </select>
      </div>

      <!-- Nama Pemilik -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-user me-1 text-[var(--muted)]"></i> Nama Pemilik</label>
        <input class="input" placeholder="Contoh: Andi Pratama" value="{{ isset($umkm) ? 'Andi Pratama' : '' }}">
      </div>

      <!-- Nomor WhatsApp / HP -->
      <div class="form-field">
        <label class="label"><i class="fa-brands fa-whatsapp me-1 text-[var(--muted)]"></i> Nomor WhatsApp / HP</label>
        <input class="input" placeholder="Contoh: 081234567890" value="{{ isset($umkm) ? '081234567890' : '' }}">
      </div>

      <!-- Alamat Lengkap -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-location-dot me-1 text-[var(--muted)]"></i> Alamat Lengkap</label>
        <input class="input" placeholder="Contoh: Dusun Mekar RT 02 / RW 04, Desa Sukamaju" value="{{ isset($umkm) ? 'Dusun Mekar, RT 02 / RW 04' : '' }}">
      </div>

      <!-- Deskripsi Usaha -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi Usaha</label>
        <textarea class="textarea" placeholder="Ceritakan keunggulan, sejarah singkat, atau spesialisasi usaha ini...">{{ isset($umkm) ? 'Usaha olahan biji kopi asli lereng pegunungan Desa Sukamaju.' : '' }}</textarea>
      </div>

      <!-- Foto Sampul -->
      <div class="form-field col-span-full">
        <label class="label"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Sampul Usaha</label>
        <input class="input" type="file">
        <div class="map !min-h-[140px] mt-3 flex flex-col items-center justify-center gap-2 text-[var(--muted)] border border-dashed border-[var(--line)] rounded-2xl bg-white/50 p-4">
          <i class="fa-solid fa-cloud-arrow-up text-3xl text-[var(--primary)]"></i>
          <span class="text-sm font-semibold">Unggah foto sampul banner UMKM (JPG, PNG, WEBP — Max 2MB)</span>
        </div>
      </div>

      <!-- Status -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-toggle-on me-1 text-[var(--muted)]"></i> Status Keaktifan</label>
        <select class="select">
          <option selected>Aktif</option>
          <option>Draft</option>
          <option>Non-Aktif</option>
        </select>
      </div>

      <!-- Tampilkan di Beranda -->
      <div class="form-field">
        <label class="label"><i class="fa-solid fa-globe me-1 text-[var(--muted)]"></i> Tampilkan di Beranda Public</label>
        <select class="select">
          <option selected>Ya — Tampilkan sebagai UMKM Pilihan</option>
          <option>Tidak — Hanya di Halaman UMKM</option>
        </select>
      </div>

    </div>

    <!-- Info Bantuan Tambah Produk -->
    <div class="mt-6 p-4 rounded-xl border border-blue-200 bg-blue-50/50 flex items-center gap-3 text-sm text-blue-900">
      <i class="fa-solid fa-circle-info text-blue-600 text-lg"></i>
      <span><strong>Catatan:</strong> Setelah menyimpan profil UMKM ini, Anda dapat langsung menambahkan katalog produk usaha ini di halaman detail UMKM.</span>
    </div>

    <div class="actions flex items-center gap-3 mt-7">
      <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.umkm.index') }}">
        <i class="fa-solid fa-xmark"></i> Batal
      </a>
      <button class="btn flex items-center gap-2" type="button">
        <i class="fa-solid fa-floppy-disk"></i>
        <span>{{ isset($umkm) ? 'Simpan Perubahan' : 'Simpan Profil UMKM' }}</span>
      </button>
    </div>
  </form>
</div>
@endsection

