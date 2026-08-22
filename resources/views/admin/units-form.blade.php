@extends('layouts.admin')

@section('title', isset($unit) ? 'Edit Unit Desa — Admin' : 'Tambah Unit Desa — Admin')
@section('active', 'units')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.units.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Unit Desa
    </a>
    <strong><i class="fa-solid fa-building-flag me-1"></i> {{ isset($unit) ? 'Edit Unit Desa' : 'Tambah Unit Desa Baru' }}</strong>
</header>
@endsection

@section('content')
<div class="w-full card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
    <div class="kicker">Kelembagaan</div>
    <h1 class="text-2xl font-extrabold" style="color:var(--ink)"><i class="fa-solid fa-building-flag me-2 text-[var(--primary)]"></i> {{ isset($unit) ? 'Edit Profil Unit Desa' : 'Tambah Unit Desa Baru' }}</h1>
    <p class="mt-1 text-sm mb-6" style="color:var(--muted)">Lengkapi rincian penanggung jawab, program kerja, dan profil unit desa.</p>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <strong class="font-bold">Terjadi kesalahan input:</strong>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ isset($unit) ? route('admin.units.update', $unit) : route('admin.units.store') }}" enctype="multipart/form-data">
        @csrf
        @if (isset($unit))
            @method('PUT')
        @endif

        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
            <div class="form-field">
                <label class="label" for="nama"><i class="fa-solid fa-sitemap me-1 text-[var(--muted)]"></i> Nama Unit Desa <span class="text-red-500">*</span></label>
                <input id="nama" name="nama" class="input" placeholder="Contoh: BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}" value="{{ old('nama', $unit->nama ?? '') }}" required>
            </div>

            <div class="form-field">
                <label class="label" for="penanggung_jawab"><i class="fa-solid fa-user-tie me-1 text-[var(--muted)]"></i> Ketua / Penanggung Jawab</label>
                <input id="penanggung_jawab" name="penanggung_jawab" class="input" placeholder="Contoh: Rizal Hidayat" value="{{ old('penanggung_jawab', $unit->penanggung_jawab ?? '') }}">
            </div>

            <div class="form-field">
                <label class="label" for="kategori"><i class="fa-solid fa-tag me-1 text-[var(--muted)]"></i> Kategori Unit</label>
                <select id="kategori" name="kategori" class="select">
                    <option value="">Pilih Kategori</option>
                    @foreach (['Ekonomi', 'Sosial & Keluarga', 'Kepemudaan', 'Kesehatan', 'Pertanian', 'Keuangan Warga'] as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $unit->kategori ?? '') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-field">
                <label class="label" for="kontak"><i class="fa-solid fa-phone me-1 text-[var(--muted)]"></i> Nomor Kontak / Email Unit</label>
                <input id="kontak" name="kontak" class="input" placeholder="Contoh: 0812-3456-7890 / email@desa.id" value="{{ old('kontak', $unit->kontak ?? '') }}">
            </div>

            <!-- Foto Sampul Unit Desa dengan Pratinjau Langsung -->
            <div class="form-field full min-[641px]:col-span-2">
                <label class="label" for="foto"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Sampul Unit Desa</label>
                <div class="flex items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50" style="border-color:var(--line)">
                    <div class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0">
                        <img id="unit-preview" src="{{ isset($unit) && $unit->foto ? asset('storage/' . $unit->foto) : '' }}" class="preview-img w-full h-full object-cover {{ isset($unit) && $unit->foto ? '' : 'hidden' }}">
                        <i id="unit-placeholder" class="fa-solid fa-building-flag text-3xl text-slate-300 placeholder-box {{ isset($unit) && $unit->foto ? 'hidden' : '' }}"></i>
                    </div>
                    <div class="text-xs text-[var(--muted)]">
                        <p class="font-bold text-[var(--ink)] mb-1">Pratinjau Foto Sampul Unit</p>
                        <p>Format JPG, PNG, atau WEBP. Maksimal 2MB.</p>
                    </div>
                </div>
                <input id="foto" name="foto" class="input" type="file" accept="image/*" data-preview="#unit-preview" data-placeholder="#unit-placeholder">
            </div>

            <div class="form-field full min-[641px]:col-span-2">
                <label class="label" for="deskripsi"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi Singkat Unit</label>
                <textarea id="deskripsi" name="deskripsi" class="textarea" rows="4" placeholder="Ceritakan peran, visi, dan kegiatan utama unit desa...">{{ old('deskripsi', $unit->deskripsi ?? '') }}</textarea>
            </div>

            <div class="form-field full min-[641px]:col-span-2">
                <label class="label" for="program_kerja"><i class="fa-solid fa-list-check me-1 text-[var(--muted)]"></i> Program Kerja Utama</label>
                <textarea id="program_kerja" name="program_kerja" class="textarea" rows="4" placeholder="Tuliskan daftar program kerja unggulan, pisahkan per baris...">{{ old('program_kerja', $unit->program_kerja ?? '') }}</textarea>
            </div>

            <div class="form-field">
                <label class="label" for="status"><i class="fa-solid fa-toggle-on me-1 text-[var(--muted)]"></i> Status Keaktifan</label>
                <select id="status" name="status" class="select" required>
                    @foreach (['Aktif', 'Draft', 'Arsip'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $unit->status ?? 'Aktif') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-field">
                <label class="label" for="urutan"><i class="fa-solid fa-arrow-down-1-9 me-1 text-[var(--muted)]"></i> Urutan Tampil</label>
                <input id="urutan" name="urutan" class="input" type="number" min="0" value="{{ old('urutan', $unit->urutan ?? 0) }}" required>
            </div>
        </div>

        <div class="actions flex items-center gap-3 mt-7">
            <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.units.index') }}">
                <i class="fa-solid fa-xmark"></i> Batal
            </a>
            <button class="btn flex items-center gap-2" type="submit">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ isset($unit) ? 'Perbarui Unit Desa' : 'Simpan Unit Desa' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
