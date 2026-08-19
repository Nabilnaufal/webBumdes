@extends('layouts.admin')

@section('title', 'Form Unit Desa — Admin')
@section('active', 'units')

@section('topbar')
<header class="admin-topbar"><a href="{{ route('admin.units.index') }}">← Kembali</a><strong>Form Unit Desa</strong></header>
@endsection

@section('content')
<div class="card card-body p-[var(--panel-padding)]"><div class="kicker">Kelembagaan</div><h1>Tambah unit desa</h1><form class="mt-[26px]"><div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]"><div class="form-field"><label class="label">Nama unit</label><input class="input" placeholder="Contoh: BUMDes Sukamaju"></div><div class="form-field"><label class="label">Ketua / Penanggung jawab</label><input class="input" placeholder="Nama ketua unit"></div><div class="form-field"><label class="label">Kategori</label><select class="select"><option>Ekonomi</option><option>Kesehatan</option><option>Pemuda</option><option>Pertanian</option><option>Sosial</option></select></div><div class="form-field"><label class="label">Kontak unit</label><input class="input" placeholder="Nomor telepon atau email"></div><div class="form-field full col-span-full"><label class="label">Deskripsi unit</label><textarea class="textarea" placeholder="Ceritakan peran unit desa ini..."></textarea></div><div class="form-field full col-span-full"><label class="label">Program utama</label><textarea class="textarea" placeholder="Tulis program, pisahkan per baris..."></textarea></div><div class="form-field"><label class="label">Ikon singkat</label><input class="input" maxlength="2" placeholder="✦"></div><div class="form-field"><label class="label">Status</label><select class="select"><option>Aktif</option><option>Draft</option><option>Arsip</option></select></div></div><div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full"><a class="btn ghost" href="{{ route('admin.units.index') }}">Batal</a><button class="btn" type="button">Simpan unit</button></div></form></div>
@endsection
