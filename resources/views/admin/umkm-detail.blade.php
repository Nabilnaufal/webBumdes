@extends('layouts.admin')

@section('title', 'Detail UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar"><a href="{{ route('admin.umkm.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]"><i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola UMKM</a><strong><i class="fa-solid fa-store me-1"></i> Detail UMKM</strong></header>
@endsection

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div><div class="flex items-center gap-2 mb-1"><span class="badge">{{ $umkm->kategori ?: 'UMKM' }}</span><span class="badge">{{ $umkm->status }}</span></div><h1 class="text-2xl font-extrabold" style="color:var(--ink)">{{ $umkm->nama }}</h1><p class="text-sm mt-1" style="color:var(--muted)"><i class="fa-solid fa-user me-1"></i> Pemilik: <strong>{{ $umkm->pemilik ?: '-' }}</strong> · <i class="fa-solid fa-location-dot me-1"></i> Alamat: <strong>{{ $umkm->alamat ?: '-' }}</strong></p></div>
    <div class="flex items-center gap-2"><a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn ghost text-xs">Edit Profil UMKM</a><form method="POST" action="{{ route('admin.umkm.destroy', $umkm) }}" onsubmit="return confirm('Hapus UMKM ini?');">@csrf @method('DELETE')<button class="btn text-xs" style="background:#dc2626;color:#fff" type="submit">Hapus UMKM</button></form></div>
</div>

<div class="grid grid-cols-1 min-[961px]:grid-cols-3 gap-6">
    <div class="min-[961px]:col-span-2 card p-5 rounded-2xl bg-white border" style="border-color:var(--line)">
        @if ($umkm->foto)<div class="relative h-[260px] rounded-xl overflow-hidden mb-4"><img src="{{ asset('storage/' . $umkm->foto) }}" alt="{{ $umkm->nama }}" class="w-full h-full object-cover"></div>@endif
        <h3 class="font-bold text-base mb-1" style="color:var(--ink)">Tentang Usaha</h3><p class="text-sm leading-relaxed" style="color:var(--muted)">{{ $umkm->deskripsi ?: 'Belum ada deskripsi usaha.' }}</p>
    </div>
    <div class="card p-5 rounded-2xl bg-white border" style="border-color:var(--line)"><h3 class="font-bold text-base border-b pb-3" style="border-color:var(--line);color:var(--ink)">Informasi Tambahan</h3><div class="space-y-3 text-sm mt-4"><div class="flex justify-between py-1"><span style="color:var(--muted)">Kontak / WA</span><strong>{{ $umkm->kontak ?: '-' }}</strong></div></div></div>
</div>
@endsection
