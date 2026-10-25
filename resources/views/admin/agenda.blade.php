@extends('layouts.admin')

@section('title', 'Berita Bumdesa — Admin')
@section('active', 'agenda')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> Dashboard
    </a>
    <strong><i class="fa-solid fa-newspaper me-1"></i> Berita Bumdesa</strong>
</header>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <div class="kicker">Informasi Bumdes</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Berita Bumdesa</h1>
        <p class="mt-1 text-sm" style="color:var(--muted)">Bagikan informasi penjualan produk dan perkembangan usaha Bumdes kepada warga.</p>
    </div>
    <a class="btn flex shrink-0 items-center gap-2" href="{{ route('admin.agenda.create') }}">
        <i class="fa-solid fa-plus"></i> Tambah Berita
    </a>
</div>

<form method="GET" action="{{ route('admin.agenda.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
    <div class="relative min-w-[220px] flex-1">
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[var(--muted)]"></i>
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau isi berita..." class="input !pl-9 w-full" autocomplete="off">
    </div>
    <button class="btn flex items-center gap-1.5" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
    @if ($search)
        <a href="{{ route('admin.agenda.index') }}" class="btn ghost flex items-center gap-1.5"><i class="fa-solid fa-xmark"></i> Reset</a>
    @endif
</form>

@if ($agendas->isEmpty())
    <div class="card rounded-2xl border bg-white p-8 text-center text-[var(--muted)]" style="border-color:var(--line)">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-xl text-[var(--primary)]">
            <i class="fa-solid fa-newspaper"></i>
        </div>
        @if ($search)
            <p class="text-sm font-bold text-[var(--ink)]">Berita tidak ditemukan</p>
            <p class="mt-1 mb-4 text-xs">Tidak ada berita yang cocok dengan pencarian tersebut.</p>
            <a href="{{ route('admin.agenda.index') }}" class="btn ghost inline-flex items-center gap-1.5 text-xs"><i class="fa-solid fa-xmark"></i> Reset Pencarian</a>
        @else
            <p class="text-sm font-bold text-[var(--ink)]">Belum Ada Berita Bumdes</p>
            <p class="mt-1 mb-4 text-xs">Tambahkan berita pertama untuk ditampilkan kepada warga.</p>
            <a href="{{ route('admin.agenda.create') }}" class="btn ghost inline-flex items-center gap-1.5 text-xs"><i class="fa-solid fa-plus"></i> Tambah Berita Pertama</a>
        @endif
    </div>
@else
    @if ($search)
        <p class="mb-4 text-xs text-[var(--muted)]">Menampilkan <strong>{{ $agendas->total() }}</strong> berita untuk "<strong>{{ $search }}</strong>".</p>
    @endif

    <div class="grid grid-cols-1 gap-5 min-[641px]:grid-cols-2 min-[1024px]:grid-cols-3">
        @foreach ($agendas as $ag)
            <article class="flex flex-col overflow-hidden rounded-2xl border bg-white" style="border-color:var(--line);box-shadow:0 2px 12px rgba(0,0,0,.06)">
                <div class="h-[180px] overflow-hidden bg-slate-100">
                    <img class="h-full w-full object-cover" src="{{ $ag->foto ? asset('storage/' . $ag->foto) : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $ag->judul }}">
                </div>
                <div class="flex flex-1 flex-col p-4">
                    <p class="mb-2 text-xs font-bold text-[var(--primary)]"><i class="fa-regular fa-calendar me-1"></i>{{ $ag->created_at?->translatedFormat('d F Y') }}</p>
                    <h2 class="text-base font-extrabold leading-snug text-[var(--ink)]">{{ $ag->judul }}</h2>
                    <p class="mt-2 line-clamp-3 text-sm text-[var(--muted)]">{{ $ag->deskripsi }}</p>
                    <div class="mt-5 flex items-center justify-between gap-2 border-t pt-3" style="border-color:var(--line)">
                        <a class="btn ghost flex items-center gap-1.5 !px-3 !py-1.5 text-xs" href="{{ route('admin.agenda.edit', $ag) }}">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.agenda.destroy', $ag) }}" onsubmit="return confirm('Hapus berita ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn flex items-center gap-1.5 !bg-rose-600 !px-3 !py-1.5 !text-xs !text-white" type="submit"><i class="fa-solid fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if ($agendas->hasPages())
        <div class="mt-6">{{ $agendas->links() }}</div>
    @endif
@endif
@endsection
