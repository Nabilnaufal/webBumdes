@extends('layouts.admin')

@section('title', 'Kelola UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}">← Dashboard</a>
    <strong><i class="fa-solid fa-store me-1"></i> Kelola UMKM</strong>
</header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-8 max-[640px]:block max-[640px]:mb-6">
    <div>
        <div class="kicker">Konten Lokal</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Kelola UMKM Desa</h1>
        <p class="mt-1 text-sm" style="color:var(--muted)">Daftar usaha mikro, kecil, dan menengah mitra BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}.</p>
    </div>
    <a class="btn flex items-center gap-2" href="{{ route('admin.umkm.create') }}"><i class="fa-solid fa-plus"></i> Tambah UMKM</a>
</div>

@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('success') }}</div>
@endif

<div class="card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
    @if ($umkms->isEmpty())
        <div class="p-8 text-center text-[var(--muted)]">Belum ada UMKM yang terdaftar.</div>
    @else
        <div class="table-wrap overflow-auto">
            <table class="table w-full text-left border-collapse">
                <thead><tr class="border-b" style="border-color:var(--line)">
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Nama Usaha</th>
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Kategori</th>
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Pemilik</th>
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Status</th>
                    <th class="py-3 px-4 text-xs uppercase text-right" style="color:var(--muted)">Aksi</th>
                </tr></thead>
                <tbody class="divide-y" style="divide-color:var(--line)">
                    @foreach ($umkms as $umkm)
                        <tr>
                            <td class="py-3.5 px-4 font-bold"><a href="{{ route('admin.umkm.show', $umkm) }}" class="text-[var(--primary)] hover:underline">{{ $umkm->nama }}</a></td>
                            <td class="py-3.5 px-4 text-sm">{{ $umkm->kategori ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-sm">{{ $umkm->pemilik ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-sm"><span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full {{ $umkm->status === 'Aktif' ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $umkm->status }}</span></td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.umkm.show', $umkm) }}" class="btn ghost !py-1 !px-2.5 !text-xs">Detail</a>
                                <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn ghost !py-1 !px-2.5 !text-xs">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.umkm.destroy', $umkm) }}" onsubmit="return confirm('Hapus UMKM ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn !py-1 !px-2.5 !text-xs" style="background:#dc2626;color:#fff" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
