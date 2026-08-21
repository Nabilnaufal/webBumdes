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
                <a class="btn secondary" href="mailto:{{ $unit->kontak }}">Hubungi Unit</a>
            </div>
        @endif
    </div>
</div>

<section class="section py-24 max-[640px]:py-[52px]">
    <div class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-[22px] min-[641px]:gap-[30px]">
        <article data-aos="fade-up">
            @if ($unit->foto)
                <img class="w-full max-h-[420px] object-cover rounded-2xl mb-8" src="{{ asset('storage/' . $unit->foto) }}" alt="{{ $unit->nama }}">
            @endif
            <div class="kicker">Tentang unit</div>
            <h2>{{ $unit->nama }}</h2>
            <p class="mt-[18px]">{{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}</p>

            @if ($unit->program_kerja)
                <div class="card card-body p-[var(--panel-padding)] mt-[30px]">
                    <h3>Program kerja</h3>
                    <ul class="list mt-[14px] grid gap-3 p-0 m-0 list-none [&_li]:flex [&_li]:gap-2.5 [&_li]:before:font-black [&_li]:before:text-[var(--primary)] [&_li]:before:content-['-']">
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
            <div class="card card-body p-[var(--panel-padding)]">
                <div class="kicker">Informasi unit</div>
                @if ($unit->penanggung_jawab)
                    <h3>{{ $unit->penanggung_jawab }}</h3>
                    <p class="mt-[8px]">Penanggung jawab</p>
                @endif
                @if ($unit->kontak)
                    <p class="mt-[18px]">{{ $unit->kontak }}</p>
                @endif
                <a class="btn mt-[18px]" href="{{ route('units.index') }}">Kembali ke Unit Desa</a>
            </div>
        </aside>
    </div>
</section>
@endsection

@push('modals')
<div id="lightbox" class="modal" aria-hidden="true"><div class="modal-card"><button class="close" data-modal-close aria-label="Tutup">X</button><img id="lightbox-image" src="" alt=""></div></div>
@endpush
