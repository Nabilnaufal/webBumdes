@extends('layouts.admin')

@section('title', 'Settings — Admin')
@section('active', 'settings')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Users
    </a>
    <strong><i class="fa-solid fa-gear me-1"></i> Pengaturan Situs</strong>
</header>
@endsection

@section('content')
<div class="w-full card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
    <div class="kicker">Konfigurasi Situs</div>
    <h1 class="text-2xl font-extrabold" style="color:var(--ink)"><i class="fa-solid fa-sliders me-2 text-[var(--primary)]"></i> Pengaturan Umum Desa</h1>
    <p class="mt-1 text-sm mb-6" style="color:var(--muted)">Kelola nama desa, email kontak, alamat resmi, dan deskripsi singkat portal publik.</p>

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

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
            <div class="form-field full col-span-full">
                <label class="label"><i class="fa-solid fa-building-columns me-1 text-[var(--muted)]"></i> Nama Desa / Institusi <span class="text-red-500">*</span></label>
                <input name="nama_desa" class="input" value="{{ old('nama_desa', $setting->nama_desa ?? 'Bumdes Marindal 2') }}" required>
            </div>

            <div class="form-field">
                <label class="label"><i class="fa-solid fa-envelope me-1 text-[var(--muted)]"></i> Email Admin / Kontak Resmi</label>
                <input name="email" type="email" class="input" value="{{ old('email', $setting->email ?? 'halo@desamarindal2.id') }}">
            </div>

            <div class="form-field">
                <label class="label"><i class="fa-brands fa-whatsapp me-1 text-emerald-600"></i> No. Telepon / WhatsApp BUMDes</label>
                <input name="telepon" class="input" value="{{ old('telepon', $setting->telepon ?? '08123456789') }}" placeholder="Contoh: 08123456789">
            </div>

            <div class="form-field full col-span-full">
                <label class="label"><i class="fa-solid fa-location-dot me-1 text-[var(--muted)]"></i> Alamat Resmi Desa</label>
                <input class="input" name="alamat" value="{{ old('alamat', $setting->alamat ?? 'Jl. Raya Marindal 2 No. 1, Medan') }}">
            </div>

            <div class="form-field full col-span-full">
                <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi Singkat Portal Desa</label>
                <textarea class="textarea" name="deskripsi" rows="4">{{ old('deskripsi', $setting->deskripsi ?? 'Portal resmi Bumdes Marindal 2 dan UMKM lokal.') }}</textarea>
            </div>
            <div class="form-field"><label class="label">Logo Bumdes</label><input name="logo" type="file" accept="image/*" class="input">@if($setting->logo)<img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo" class="mt-3 h-16 w-16 object-contain">@endif</div>
            <div class="form-field"><label class="label">TikTok URL</label><input name="tiktok_url" type="url" class="input" value="{{ old('tiktok_url', $setting->tiktok_url ?? '') }}" placeholder="https://www.tiktok.com/@akun"></div>
            <div class="form-field"><label class="label">Username TikTok</label><input name="tiktok_username" class="input" value="{{ old('tiktok_username', $setting->tiktok_username ?? '') }}" placeholder="@akun_tiktok"></div>
            <div class="form-field"><label class="label">Facebook URL</label><input name="facebook_url" type="url" class="input" value="{{ old('facebook_url', $setting->facebook_url ?? '') }}" placeholder="https://facebook.com/akun"></div>
            <div class="form-field"><label class="label">Username Facebook</label><input name="facebook_username" class="input" value="{{ old('facebook_username', $setting->facebook_username ?? '') }}" placeholder="Nama Halaman Facebook"></div>
            <div class="form-field"><label class="label">Instagram URL</label><input name="instagram_url" type="url" class="input" value="{{ old('instagram_url', $setting->instagram_url ?? '') }}" placeholder="https://instagram.com/akun"></div>
            <div class="form-field"><label class="label">Username Instagram</label><input name="instagram_username" class="input" value="{{ old('instagram_username', $setting->instagram_username ?? '') }}" placeholder="@akun_instagram"></div>
        </div>

        <div class="mt-7">
            <button class="btn flex items-center gap-2" type="submit">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection
