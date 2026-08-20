@extends('layouts.admin')

@section('title', 'Tambah Agenda — Admin')
@section('active', 'agenda')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.agenda.index') }}">← Kembali ke Agenda</a>
    <strong><i class="fa-solid fa-calendar-plus me-1"></i> Tambah Agenda Baru</strong>
</header>
@endsection

@section('content')
<div class="card card-body p-[var(--panel-padding)]">
    <div class="kicker">Kegiatan Desa</div>
    <h1><i class="fa-solid fa-calendar-plus me-2"></i> Tambah Agenda Baru</h1>

    <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">

            <!-- Judul Agenda -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label"><i class="fa-solid fa-heading me-1 text-[var(--muted)]"></i> Judul Agenda / Kegiatan</label>
                <input class="input" placeholder="Contoh: Rapat Koordinasi Pengurus BUMDes Kuartal III">
            </div>

            <!-- Tanggal Mulai -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-calendar-day me-1 text-[var(--muted)]"></i> Tanggal Mulai</label>
                <input class="input" type="date">
            </div>

            <!-- Tanggal Selesai -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-calendar-check me-1 text-[var(--muted)]"></i> Tanggal Selesai</label>
                <input class="input" type="date">
            </div>

            <!-- Jam Mulai -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-clock me-1 text-[var(--muted)]"></i> Jam Mulai</label>
                <input class="input" type="time" value="08:00">
            </div>

            <!-- Jam Selesai -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-clock me-1 text-[var(--muted)]"></i> Jam Selesai</label>
                <input class="input" type="time" value="12:00">
            </div>

            <!-- Lokasi Kegiatan -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-location-dot me-1 text-[var(--muted)]"></i> Lokasi Kegiatan</label>
                <input class="input" placeholder="Contoh: Balai {{ $setting->nama_desa ?? 'Desa Sukamaju' }} / Gedung BUMDes Lt. 2">
            </div>

            <!-- Kategori -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-tag me-1 text-[var(--muted)]"></i> Kategori Kegiatan</label>
                <select class="select">
                    <option>Pilih Kategori</option>
                    <option>Rapat</option>
                    <option>Pelatihan</option>
                    <option>Panen</option>
                    <option>Musyawarah</option>
                    <option>Pameran / Bazaar</option>
                    <option>Kesehatan</option>
                    <option>Sosial</option>
                    <option>Lainnya</option>
                </select>
            </div>

            <!-- Penyelenggara -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-building me-1 text-[var(--muted)]"></i> Penyelenggara / Unit</label>
                <select class="select">
                    <option>Pilih Unit Penyelenggara</option>
                    <option selected>BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}</option>
                    <option>PKK Desa</option>
                    <option>Karang Taruna</option>
                    <option>Posyandu</option>
                    <option>Gapoktan</option>
                    <option>Koperasi Warga</option>
                    <option>Perangkat Desa</option>
                </select>
            </div>

            <!-- Sasaran Peserta -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-users me-1 text-[var(--muted)]"></i> Sasaran Peserta</label>
                <input class="input" placeholder="Contoh: Pengurus BUMDes, Ibu PKK, Warga Umum...">
            </div>

            <!-- Foto Agenda -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto / Banner Agenda</label>
                <input class="input" type="file">
                <div class="map !min-h-[130px] mt-3 flex flex-col items-center justify-center gap-2 text-[var(--muted)] border border-dashed border-[var(--line)] rounded-2xl bg-white/50 p-4">
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-[var(--primary)]"></i>
                    <span class="text-sm font-semibold">Unggah foto banner agenda (Format: JPG, PNG, WEBP — Max 2MB)</span>
                </div>
            </div>

            <!-- Deskripsi Kegiatan -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi Kegiatan</label>
                <textarea class="textarea" placeholder="Tuliskan latar belakang, tujuan, dan informasi lengkap tentang kegiatan ini..."></textarea>
            </div>

            <!-- Status -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-toggle-on me-1 text-[var(--muted)]"></i> Status Agenda</label>
                <select class="select">
                    <option selected>Akan Datang</option>
                    <option>Berlangsung</option>
                    <option>Selesai</option>
                    <option>Dibatalkan</option>
                </select>
            </div>

            <!-- Tampil di Publik -->
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-globe me-1 text-[var(--muted)]"></i> Tampil di Halaman Publik</label>
                <select class="select">
                    <option selected>Ya — Tampilkan</option>
                    <option>Tidak — Sembunyikan</option>
                </select>
            </div>

        </div>

        <div class="actions flex items-center gap-3 mt-7">
            <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.agenda.index') }}">
                <i class="fa-solid fa-xmark"></i> Batal
            </a>
            <button class="btn flex items-center gap-2" type="button">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Agenda</span>
            </button>
        </div>
    </form>
</div>
@endsection
