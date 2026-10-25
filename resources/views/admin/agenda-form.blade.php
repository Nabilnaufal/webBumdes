@extends('layouts.admin')

@section('title', isset($agenda) ? 'Edit Berita — Admin' : 'Tambah Berita — Admin')
@section('active', 'agenda')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.agenda.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
    </a>
    <strong><i class="fa-solid fa-newspaper me-1"></i> {{ isset($agenda) ? 'Edit Berita' : 'Tambah Berita' }}</strong>
</header>
@endsection

@section('content')
<div class="w-full card card-body rounded-2xl border bg-white p-[var(--panel-padding)]" style="border-color:var(--line)">
    <div class="kicker">Informasi Bumdes</div>
    <h1 class="text-2xl font-extrabold" style="color:var(--ink)">
        <i class="fa-solid fa-newspaper me-2 text-[var(--primary)]"></i>
        {{ isset($agenda) ? 'Edit Berita Bumdes' : 'Tambah Berita Bumdes' }}
    </h1>
    <p class="mt-1 mb-6 text-sm" style="color:var(--muted)">
        Tulis informasi singkat seputar penjualan produk, stok, atau perkembangan usaha Bumdes. Berita akan langsung tampil di halaman publik.
    </p>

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

    <form method="POST" action="{{ isset($agenda) ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}" enctype="multipart/form-data">
        @csrf
        @if (isset($agenda))
            @method('PUT')
        @endif

        <div class="form-grid grid grid-cols-1 gap-4">
            <div class="form-field">
                <label class="label"><i class="fa-solid fa-heading me-1 text-[var(--muted)]"></i> Judul Berita <span class="text-red-500">*</span></label>
                <input class="input" name="judul" placeholder="Contoh: Produk A dari Toko Bumdes Terjual 1.000 Unit" value="{{ old('judul', $agenda->judul ?? '') }}" required>
            </div>

            <div class="form-field">
                <label class="label"><i class="fa-solid fa-image me-1 text-[var(--muted)]"></i> Foto Berita</label>
                <div class="mb-3 flex flex-wrap items-center gap-4 rounded-2xl border bg-slate-50/50 p-3" style="border-color:var(--line)">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border bg-white">
                        <img id="agenda-preview" src="{{ isset($agenda) && $agenda->foto ? asset('storage/' . $agenda->foto) : '' }}" class="preview-img h-full w-full object-cover {{ isset($agenda) && $agenda->foto ? '' : 'hidden' }}">
                        <i id="agenda-placeholder" class="fa-solid fa-newspaper text-3xl text-slate-300 placeholder-box {{ isset($agenda) && $agenda->foto ? 'hidden' : '' }}"></i>
                    </div>
                    <div class="min-w-0 flex-1 text-xs text-[var(--muted)]">
                        <p class="mb-1 font-bold text-[var(--ink)]">Pratinjau Foto Berita</p>
                        <p class="break-words">Format JPG, PNG, atau WEBP — maksimal 2MB.</p>
                    </div>
                </div>
                <input class="input" type="file" name="foto" accept="image/*" data-preview="#agenda-preview" data-placeholder="#agenda-placeholder">
            </div>

            <div class="form-field">
                <label class="label"><i class="fa-solid fa-file-lines me-1 text-[var(--muted)]"></i> Isi Berita <span class="text-red-500">*</span></label>
                <textarea class="textarea" name="deskripsi" rows="7" placeholder="Contoh: Produk A dari Toko Bumdes terjual sebanyak 1.000 unit pada pekan ini..." required>{{ old('deskripsi', $agenda->deskripsi ?? '') }}</textarea>
            </div>
        </div>

        <div class="actions mt-7 flex items-center gap-3">
            <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.agenda.index') }}">
                <i class="fa-solid fa-xmark"></i> Batal
            </a>
            <button class="btn flex items-center gap-2" type="submit">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ isset($agenda) ? 'Perbarui Berita' : 'Publikasikan Berita' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
