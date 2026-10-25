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

    <div class="grid grid-cols-1 gap-6 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3">
        @foreach ($agendas as $i => $ag)
            <article data-aos="fade-up" data-aos-delay="{{ $i * 100 }}" class="news-card">
                <div class="news-media relative h-[220px] overflow-hidden bg-slate-900/10 min-[641px]:h-[250px]">
                    <img class="h-full w-full object-cover" src="{{ $ag->foto ? asset('storage/' . $ag->foto) : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $ag->judul }}">
                </div>
                <div class="news-body relative flex min-h-[280px] flex-1 flex-col bg-[#e7f1ef] px-5 pb-[108px] pt-5 min-[641px]:px-7 min-[641px]:pb-[112px] min-[641px]:pt-6">
                    <p class="mb-2 flex items-center gap-1.5 text-xs font-bold text-[var(--primary)]">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $ag->created_at?->translatedFormat('d F Y') }}
                    </p>
                    <h2 class="news-title line-clamp-2 text-xl font-extrabold leading-tight text-[#526368] min-[641px]:text-2xl">{{ $ag->judul }}</h2>
                    <p class="news-excerpt mt-3 line-clamp-4 text-sm leading-relaxed text-[#263638] min-[641px]:text-base">{{ \Str::limit($ag->deskripsi, 180) }}</p>

                    <div class="absolute bottom-5 left-5 flex items-center gap-2 min-[641px]:left-7">
                        <a class="btn ghost flex items-center gap-1.5 !min-h-0 !px-3 !py-1.5 text-xs" href="{{ route('admin.agenda.edit', $ag) }}">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.agenda.destroy', $ag) }}" onsubmit="return confirm('Hapus berita ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn flex items-center gap-1.5 !min-h-0 !bg-rose-600 !px-3 !py-1.5 !text-xs !text-white" type="submit"><i class="fa-solid fa-trash"></i> Hapus</button>
                        </form>
                    </div>

                    <div class="news-date absolute bottom-0 right-0 flex min-h-[76px] min-w-[105px] flex-col items-center justify-center rounded-tl-2xl bg-[#45b88e] px-4 py-3 text-center text-white min-[641px]:min-h-[84px] min-[641px]:min-w-[116px]">
                        <span class="text-xl font-extrabold leading-none min-[641px]:text-2xl">{{ $ag->created_at?->translatedFormat('d M') }}</span>
                        <span class="mt-1 text-sm font-bold leading-none min-[641px]:text-base">{{ $ag->created_at?->translatedFormat('Y') }}</span>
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
