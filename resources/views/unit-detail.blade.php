@extends('layouts.public')

@section('title', $unit->nama . ' - Unit Desa')
@section('active', 'units')

@section('content')
<div class="hero">
    <div class="container hero-content" data-aos="fade-up">
        <span class="eyebrow">Unit desa{{ $unit->kategori ? ' - ' . $unit->kategori : '' }}</span>
        <h1>{{ $unit->nama }}</h1>
        <p>{{ $unit->deskripsi ?: 'Unit desa yang berperan dalam mengembangkan potensi dan pelayanan warga.' }}</p>
        @if ($unit->kontak)
            <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:mt-[22px]">
                @if (filter_var($unit->kontak, FILTER_VALIDATE_EMAIL))
                    <a class="btn secondary flex items-center gap-2" href="mailto:{{ $unit->kontak }}">
                        <i class="fa-solid fa-envelope"></i> Kirim Email
                    </a>
                @elseif (preg_match('/^[0-9\-\+\s]+$/', $unit->kontak))
                    <a class="btn secondary flex items-center gap-2" href="https://wa.me/{{ preg_replace('/\D+/', '', $unit->kontak) }}" target="_blank" rel="noreferrer">
                        <i class="fa-brands fa-whatsapp"></i> Hubungi WhatsApp
                    </a>
                @else
                    <span class="btn secondary flex items-center gap-2">
                        <i class="fa-solid fa-address-book"></i> {{ $unit->kontak }}
                    </span>
                @endif
            </div>
        @endif
    </div>
</div>

<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-[22px] min-[641px]:gap-[30px]">
        <article data-aos="fade-up">
            @if ($unit->foto)
                <div class="rounded-2xl overflow-hidden mb-8 border" style="border-color:var(--line)">
                    <img class="w-full max-h-[420px] object-cover" src="{{ asset('storage/' . $unit->foto) }}" alt="{{ $unit->nama }}">
                </div>
            @endif
            <div class="kicker">Tentang unit</div>
            <h2>{{ $unit->nama }}</h2>
            <p class="mt-[18px] text-[var(--muted)] leading-relaxed">{{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}</p>

            @if ($unit->program_kerja)
                <div class="card card-body p-[var(--panel-padding)] mt-[30px] rounded-2xl bg-white border" style="border-color:var(--line)">
                    <h3 class="font-extrabold text-lg flex items-center gap-2"><i class="fa-solid fa-list-check text-[var(--primary)]"></i> Program Kerja Utama</h3>
                    <ul class="list mt-[14px] grid gap-3 p-0 m-0 list-none [&_li]:flex [&_li]:gap-2.5 [&_li]:before:font-black [&_li]:before:text-[var(--primary)] [&_li]:before:content-['✓']">
                        @foreach (preg_split('/\r\n|\r|\n/', $unit->program_kerja) as $program)
                            @if (trim($program))
                                <li>{{ trim($program) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif
        </article>

        <aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static">
            <div class="card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
                <div class="kicker">Informasi unit</div>
                @if ($unit->penanggung_jawab)
                    <h3 class="font-extrabold text-lg text-[var(--ink)] mt-1">{{ $unit->penanggung_jawab }}</h3>
                    <p class="text-xs text-[var(--muted)] mt-1 flex items-center gap-1.5"><i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Ketua / Penanggung Jawab</p>
                @endif
                @if ($unit->kontak)
                    <div class="mt-4 pt-4 border-t" style="border-color:var(--line)">
                        <span class="text-xs text-[var(--muted)] font-semibold">Kontak Informasi:</span>
                        <p class="font-bold text-sm text-[var(--ink)] mt-0.5">{{ $unit->kontak }}</p>
                    </div>
                @endif
                <a class="btn mt-[20px] w-full flex items-center justify-center gap-2" href="{{ route('units.index') }}">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Unit Desa
                </a>
            </div>
        </aside>
    </div>
</section>
@endsection
