@extends('layouts.admin')

@section('title', isset($unit) ? 'Edit Unit Desa — Admin' : 'Tambah Unit Desa — Admin')
@section('active', 'units')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.units.index') }}">← Kembali ke Unit Desa</a>
    <strong><i class="fa-solid fa-sitemap me-1"></i> {{ isset($unit) ? 'Edit Unit Desa' : 'Tambah Unit Desa Baru' }}</strong>
</header>
@endsection

@section('content')
<div class="card card-body p-[var(--panel-padding)]">
    <div class="kicker">Kelembagaan</div>
    <h1><i class="fa-solid fa-building-flag me-2"></i> {{ isset($unit) ? 'Edit Profil Unit Desa' : 'Tambah Unit Desa Baru' }}</h1>

    <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
            
            <!-- Nama Unit -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-sitemap me-1 text-[var(--muted)]"></i> Nama Unit Desa</label>
                <input class="input" placeholder="Contoh: BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}" value="{{ isset($unit) ? 'BUMDes ' . ($setting->nama_desa ?? 'Sukamaju') : '' }}">
            </div>

            <!-- Ketua / Penanggung Jawab -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-user-tie me-1 text-[var(--muted)]"></i> Ketua / Penanggung Jawab</label>
                <input class="input" placeholder="Contoh: Rizal Hidayat" value="{{ isset($unit) ? 'Rizal Hidayat' : '' }}">
            </div>

            <!-- Kategori Unit -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-tag me-1 text-[var(--muted)]"></i> Kategori Unit</label>
                <select class="select">
                    <option>Pilih Kategori</option>
                    <option selected>Ekonomi</option>
                    <option>Sosial & Keluarga</option>
                    <option>Kepemudaan</option>
                    <option>Kesehatan</option>
                    <option>Pertanian</option>
                    <option>Keuangan Warga</option>
                </select>
            </div>

            <!-- Kontak Unit -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-phone me-1 text-[var(--muted)]"></i> Nomor Kontak / Email Unit</label>
                <input class="input" placeholder="Contoh: 0812-3456-7890 / bumdes@desasukamaju.id">
            </div>

            <!-- Foto Sampul Unit -->
            <div class="form-field full min-[641px]:col-span-2">
                <label class="label"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Sampul Unit Desa (Header Kartu)</label>
                <input class="input" type="file">
                <div class="map !min-h-[140px] mt-3 flex flex-col items-center justify-center gap-2 text-[var(--muted)] border border-dashed border-[var(--line)] rounded-2xl bg-white/50 p-4">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-[var(--primary)]"></i>
                    <span class="text-sm font-semibold">Unggah foto header unit (Format: JPG, PNG, WEBP — Max 2MB)</span>
                </div>
            </div>

            <!-- Deskripsi Unit -->
            <div class="form-field full min-[641px]:col-span-2">
                <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi Singkat Unit</label>
                <textarea class="textarea" placeholder="Ceritakan peran, visi, dan kegiatan utama unit desa ini...">Mengelola unit usaha pertokoan desa, pembiayaan mikro warga, dan pembukaan lapangan kerja lokal.</textarea>
            </div>

            <!-- Program Kerja Utama -->
            <div class="form-field full min-[641px]:col-span-2">
                <label class="label"><i class="fa-solid fa-list-check me-1 text-[var(--muted)]"></i> Program Kerja Utama</label>
                <textarea class="textarea" placeholder="Tuliskan daftar program kerja unggulan (pisahkan per baris)...">1. Pengelolaan Pertokoan Sembako BUMDes
2. Pembinaan UMKM & Kemitraan Usaha Warga
3. Simpan Pinjam Modal Usaha Mikro</textarea>
            </div>

            <!-- Status Unit -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-toggle-on me-1 text-[var(--muted)]"></i> Status Keaktifan</label>
                <select class="select">
                    <option selected>Aktif</option>
                    <option>Draft</option>
                    <option>Arsip</option>
                </select>
            </div>

            <!-- Urutan Tampil -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-arrow-down-1-9 me-1 text-[var(--muted)]"></i> Urutan Tampil di Beranda</label>
                <input class="input" type="number" value="1">
            </div>

        </div>

        <!-- Tombol Aksi -->
        <div class="actions flex items-center gap-3 mt-7">
            <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.units.index') }}">
                <i class="fa-solid fa-xmark"></i> Batal
            </a>
            <button class="btn flex items-center gap-2" type="button">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Unit Desa</span>
            </button>
        </div>
    </form>
</div>
@endsection


