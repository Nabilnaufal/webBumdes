@extends('layouts.admin')

@section('title', isset($umkm) ? 'Edit Profil UMKM - Admin' : 'Tambah UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.umkm.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    <strong><i class="fa-solid fa-store me-1"></i> {{ isset($umkm) ? 'Edit Profil UMKM' : 'Tambah UMKM Baru' }}</strong>
</header>
@endsection

@section('content')
<div class="w-full card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
    <div class="kicker">Data Usaha</div>
    <h1 class="text-2xl font-extrabold" style="color:var(--ink)">{{ isset($umkm) ? 'Edit Profil UMKM' : 'Profil UMKM Baru' }}</h1>
    
    @if ($errors->any())
        <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="mt-6" method="POST" action="{{ isset($umkm) ? route('admin.umkm.update', $umkm) : route('admin.umkm.store') }}" enctype="multipart/form-data">
        @csrf
        @if (isset($umkm)) 
            @method('PUT') 
        @endif

        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
            <div class="form-field">
                <label class="label" for="nama">Nama Usaha <span class="text-red-500">*</span></label>
                <input id="nama" name="nama" class="input" value="{{ old('nama', $umkm->nama ?? '') }}" required>
            </div>
            
            <div class="form-field">
                <label class="label" for="kategori">Kategori Usaha</label>
                <select id="kategori" name="kategori" class="select">
                    <option value="">Pilih Kategori</option>
                    @foreach (['Kuliner', 'Kerajinan', 'Olahan Pangan', 'Jasa'] as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $umkm->kategori ?? '') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-field">
                <label class="label" for="pemilik">Nama Pemilik</label>
                <input id="pemilik" name="pemilik" class="input" value="{{ old('pemilik', $umkm->pemilik ?? '') }}">
            </div>

            <div class="form-field">
                <label class="label" for="kontak">Nomor WhatsApp / HP</label>
                <input id="kontak" name="kontak" class="input" value="{{ old('kontak', $umkm->kontak ?? '') }}">
            </div>

            <div class="form-field col-span-full">
                <label class="label" for="alamat">Alamat Lengkap</label>
                <input id="alamat" name="alamat" class="input" value="{{ old('alamat', $umkm->alamat ?? '') }}">
            </div>

            <div class="form-field col-span-full">
                <label class="label" for="deskripsi">Deskripsi Usaha</label>
                <textarea id="deskripsi" name="deskripsi" class="textarea" rows="4">{{ old('deskripsi', $umkm->deskripsi ?? '') }}</textarea>
            </div>

            <!-- Foto Sampul Usaha dengan Pratinjau Langsung -->
            <div class="form-field col-span-full">
                <label class="label" for="foto"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Sampul Usaha</label>
                <div class="flex flex-wrap items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50" style="border-color:var(--line)">
                    <div class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0">
                        <img id="umkm-preview" src="{{ isset($umkm) && $umkm->foto ? asset('storage/' . $umkm->foto) : '' }}" class="preview-img w-full h-full object-cover {{ isset($umkm) && $umkm->foto ? '' : 'hidden' }}">
                        <i id="umkm-placeholder" class="fa-solid fa-store text-3xl text-slate-300 placeholder-box {{ isset($umkm) && $umkm->foto ? 'hidden' : '' }}"></i>
                    </div>
                    <div class="min-w-0 flex-1 text-xs text-[var(--muted)]">
                        <p class="font-bold text-[var(--ink)] mb-1">Pratinjau Foto Sampul</p>
                        <p class="break-words">Unggah foto lokasi usaha atau logo UMKM (JPG, PNG, WEBP — Maksimal 2MB).</p>
                    </div>
                </div>
                <input id="foto" name="foto" class="input" type="file" accept="image/*" data-preview="#umkm-preview" data-placeholder="#umkm-placeholder">
            </div>

            <div class="form-field">
                <label class="label" for="status">Status Keaktifan</label>
                <select id="status" name="status" class="select" required>
                    @foreach (['Aktif', 'Draft', 'Non-Aktif'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $umkm->status ?? 'Aktif') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="actions flex items-center gap-3 mt-7">
            <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.umkm.index') }}">
                <i class="fa-solid fa-xmark"></i> Batal
            </a>
            <button class="btn flex items-center gap-2" type="submit">
                <i class="fa-solid fa-floppy-disk"></i> 
                <span>{{ isset($umkm) ? 'Simpan Perubahan' : 'Simpan Profil UMKM' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
