@extends('layouts.admin')

@section('title', 'Kelola Unit Desa — Admin ' . ($setting->nama_desa ?? 'Sukamaju'))
@section('active', 'units')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}">← Dashboard</a>
    <strong>Kelola Unit Desa</strong>
</header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-8 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px]">
    <div>
        <div class="kicker">Kelembagaan</div>
        <h1>Unit {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h1>
        <p class="mt-2 text-sm text-[var(--muted)]">Kelola daftar lembaga, penanggung jawab, dan program kerja unit desa.</p>
    </div>
    <a class="btn flex items-center gap-2" href="{{ route('admin.units.create') }}">
        <i class="fa-solid fa-plus"></i>
        <span>Tambah Unit Desa</span>
    </a>
</div>

@if ($units->isEmpty())
    <div class="card p-8 text-center text-[var(--muted)]">
        <i class="fa-solid fa-building-circle-exclamation text-3xl"></i>
        <p class="mt-3">Belum ada unit desa yang aktif.</p>
    </div>
@else
    <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[1024px]:grid-cols-3 gap-5">
        @foreach ($units as $unit)
            <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
                <div>
                    <div class="media relative h-[180px] w-full overflow-hidden">
                        <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="{{ $unit->foto ? asset('storage/' . $unit->foto) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $unit->nama }}">
                        @if ($unit->kategori)
                            <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">{{ $unit->kategori }}</span>
                        @endif
                    </div>
                    <div class="card-body p-5">
                        <h3 class="text-lg font-bold text-[var(--ink)]">{{ $unit->nama }}</h3>
                        @if ($unit->penanggung_jawab)
                            <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Penanggung jawab: {{ $unit->penanggung_jawab }}
                            </p>
                        @endif
                        <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">{{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}</p>
                    </div>
                </div>
                <div class="card-footer p-4 pt-0 flex items-center justify-between mt-3">
                    <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.edit', $unit) }}">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <form method="POST" action="{{ route('admin.units.destroy', $unit) }}" onsubmit="return confirm('Yakin ingin menghapus unit ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" type="submit">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection