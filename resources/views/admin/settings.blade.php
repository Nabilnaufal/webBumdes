@extends('layouts.admin')

@section('title', 'Settings — Admin')
@section('active', 'settings')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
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

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-building-columns me-1 text-[var(--muted)]"></i> Nama Desa / Institusi <span class="text-red-500">*</span></label>
                <input name="nama_desa" class="input" value="{{ old('nama_desa', $setting->nama_desa ?? 'Desa Marindal 2') }}" required>
            </div>

            <div class="form-field">
                <label class="label"><i class="fa-solid fa-envelope me-1 text-[var(--muted)]"></i> Email Admin / Kontak Resmi</label>
                <input name="email" type="email" class="input" value="{{ old('email', $setting->email ?? 'halo@desamarindal2.id') }}">
            </div>

            <div class="form-field full col-span-full">
                <label class="label"><i class="fa-solid fa-location-dot me-1 text-[var(--muted)]"></i> Alamat Resmi Desa</label>
                <input class="input" name="alamat" value="{{ old('alamat', $setting->alamat ?? 'Jl. Raya Marindal 2 No. 1, Medan') }}">
            </div>

            <div class="form-field full col-span-full">
                <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Deskripsi Singkat Portal Desa</label>
                <textarea class="textarea" name="deskripsi" rows="4">{{ old('deskripsi', $setting->deskripsi ?? 'Portal resmi Unit Desa & UMKM Desa Marindal 2') }}</textarea>
            </div>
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
