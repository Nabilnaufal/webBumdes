@extends('layouts.admin')

@section('title', 'Kelola UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> Dashboard
    </a>
    <strong><i class="fa-solid fa-store me-1"></i> Kelola UMKM</strong>
</header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-6 max-[640px]:block max-[640px]:mb-4">
    <div>
        <div class="kicker">Konten Lokal</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Kelola UMKM Desa</h1>
        <p class="mt-1 text-sm" style="color:var(--muted)">Daftar usaha mikro, kecil, dan menengah mitra Bumdes {{ $setting->nama_desa ?? 'Bumdes Desa Marindal' }}.</p>
    </div>
    <a class="btn flex items-center gap-2 shrink-0" href="{{ route('admin.umkm.create') }}"><i class="fa-solid fa-plus"></i> Tambah UMKM</a>
</div>

{{-- Search & Filter Bar --}}
<form method="GET" action="{{ route('admin.umkm.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
    <div class="relative flex-1 min-w-[200px]">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none"></i>
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, kategori, atau pemilik UMKM..."
               class="input !pl-9 w-full" autocomplete="off">
    </div>
    <select name="status" class="select !w-auto min-w-[130px]">
        <option value="">Semua Status</option>
        @foreach (['Aktif', 'Draft', 'Non-Aktif'] as $s)
            <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="btn flex items-center gap-1.5" type="submit"><i class="fa-solid fa-filter"></i> Terapkan</button>
    @if ($search || $status)
        <a href="{{ route('admin.umkm.index') }}" class="btn ghost flex items-center gap-1.5"><i class="fa-solid fa-xmark"></i> Reset</a>
    @endif
</form>

<div class="card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
    @if ($umkms->isEmpty())
        <div class="p-8 text-center text-[var(--muted)]">
            @if ($search || $status)
                <i class="fa-solid fa-magnifying-glass text-2xl mb-2 block text-[var(--primary)]"></i>
                Tidak ada UMKM yang cocok dengan pencarian "<strong>{{ $search ?: $status }}</strong>".
                <a href="{{ route('admin.umkm.index') }}" class="block mt-2 text-xs text-[var(--primary)] hover:underline">Tampilkan semua</a>
            @else
                Belum ada UMKM yang terdaftar.
            @endif
        </div>
    @else
        @if ($search || $status)
            <p class="text-xs text-[var(--muted)] mb-3">
                Menampilkan <strong>{{ $umkms->total() }}</strong> hasil
                @if ($search) untuk "<strong>{{ $search }}</strong>"@endif
                @if ($status) · Status: <strong>{{ $status }}</strong>@endif
            </p>
        @endif
        <div class="table-wrap overflow-auto">
            <table class="table w-full text-left border-collapse">
                <thead><tr class="border-b" style="border-color:var(--line)">
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Foto & Nama Usaha</th>
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Kategori</th>
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Pemilik</th>
                    <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Status</th>
                    <th class="py-3 px-4 text-xs uppercase text-right" style="color:var(--muted)">Aksi</th>
                </tr></thead>
                <tbody class="divide-y" style="divide-color:var(--line)">
                    @foreach ($umkms as $umkm)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 font-bold">
                                <div class="flex min-w-[220px] items-center gap-3">
                                    @if ($umkm->foto)
                                        <img
                                            src="{{ asset('storage/' . $umkm->foto) }}"
                                            alt="Foto {{ $umkm->nama }}"
                                            class="h-11 w-11 shrink-0 rounded-xl border object-cover"
                                            style="border-color:var(--line)"
                                        >
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border bg-emerald-50 text-[var(--primary)]" style="border-color:var(--line)">
                                            <i class="fa-solid fa-store"></i>
                                        </div>
                                    @endif
                                    <a href="{{ route('admin.umkm.show', $umkm) }}" class="text-[var(--primary)] hover:underline">{{ $umkm->nama }}</a>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-sm text-[var(--muted)]">{{ $umkm->kategori ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-sm text-[var(--muted)]">{{ $umkm->pemilik ?: '-' }}</td>
                            <td class="py-3.5 px-4 text-sm"><span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full {{ $umkm->status === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">{{ $umkm->status }}</span></td>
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
        @if ($umkms->hasPages())
            <div class="mt-6">{{ $umkms->links() }}</div>
        @endif
    @endif
</div>
@endsection
