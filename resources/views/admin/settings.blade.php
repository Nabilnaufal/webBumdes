@extends('layouts.admin')

@section('title', 'Settings — Admin')
@section('active', 'settings')

@section('topbar')
    <header class="admin-topbar"><a href="{{ route('admin.dashboard') }}">← Dashboard</a><strong>Pengaturan</strong></header>
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)]">
        <div class="kicker">Konfigurasi situs</div>
        <h1>Pengaturan umum</h1>
        <form class="mt-[26px]" action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
                <div class="form-field"><label class="label">Nama desa</label><input name="nama_desa" class="input"
                        value="{{ old('nama_desa', $setting->nama_desa) }}">
                </div>
                <div class="form-field"><label class="label">Email admin</label><input name="email" class="input"
                        value="{{ old('email', $setting->email ?? '') }}">
                </div>
                <div class="form-field full col-span-full"><label class="label">Alamat</label><input class="input"
                        name="alamat" value="{{ old('alamat', $setting->alamat ?? '') }}"></div>
                <div class="form-field full col-span-full"><label class="label">Deskripsi singkat</label>
                    <textarea class="textarea" name="deskripsi">{{ old('deskripsi', $setting->deskripsi ?? '') }}</textarea>
                </div>
            </div><button class="btn" type="submit">Simpan perubahan</button>
        </form>
    </div>
@endsection
