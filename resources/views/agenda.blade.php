@extends('layouts.public')

@section('title', 'Agenda Kegiatan — ' . ($setting->nama_desa ?? 'Desa Sukamaju'))
@section('active', 'agenda')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('home') }}">Home</a> / Agenda
</div>

<section class="page-hero" data-aos="fade-up">
    <div class="container">
        <div class="kicker">Jadwal & Kegiatan</div>
        <h1>Agenda {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h1>
        <p>Rapat, pelatihan, panen, dan berbagai kegiatan BUMDes dan unit desa lainnya yang bisa diikuti warga.</p>
    </div>
</section>

<section class="section py-4">
    <div class="container flex flex-wrap items-center gap-2">
        <button class="btn text-xs">Semua Kegiatan</button>
        <button class="btn ghost text-xs">Akan Datang</button>
        <button class="btn ghost text-xs">Berlangsung</button>
        <button class="btn ghost text-xs">Selesai</button>
    </div>
</section>

@php
$agendas = [
    ['img'=>'photo-1560472354-b33ff0c44a43','cat'=>'Rapat',      'status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Sabtu, 24 Agustus 2026 · 09.00 WIB',       'judul'=>'Rapat Koordinasi Pengurus BUMDes Kuartal III',     'desc'=>'Evaluasi pencapaian program, penyusunan RAB, dan pembahasan pengembangan unit pertokoan desa.','loc'=>'Balai ' . ($setting->nama_desa ?? 'Desa Sukamaju')],
    ['img'=>'photo-1605000797499-95a51c5269ae','cat'=>'Panen',    'status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Minggu, 1 September 2026 · 06.00 WIB',      'judul'=>'Panen Raya Gabungan Kelompok Tani Gapoktan',       'desc'=>'Panen serentak padi sawah musim tanam ketiga bersama warga, diikuti distribusi ke koperasi desa.','loc'=>'Sawah Blok B – Dusun Mekar'],
    ['img'=>'photo-1552664730-d307ca884978','cat'=>'Pelatihan',  'status'=>'Berlangsung','sc'=>'#3b82f6','tgl'=>'Senin–Rabu, 18–20 Agustus 2026 · 08.00 WIB', 'judul'=>'Pelatihan Digital Marketing untuk Pelaku UMKM',    'desc'=>'Workshop intensif pemasaran digital, foto produk, dan pengelolaan toko online bagi mitra UMKM BUMDes.','loc'=>'Gedung BUMDes Lt. 2'],
    ['img'=>'photo-1488521787991-ed7bbaae773c','cat'=>'Kesehatan','status'=>'Selesai',    'sc'=>'#94a3b8','tgl'=>'Rabu, 7 Agustus 2026 · 07.30 WIB',          'judul'=>'Posyandu Balita & Ibu Hamil Bulan Agustus',        'desc'=>'Pemeriksaan berat badan, imunisasi rutin, dan konsultasi gizi ibu hamil dan ibu menyusui.','loc'=>'Polindes ' . ($setting->nama_desa ?? 'Desa Sukamaju')],
    ['img'=>'photo-1517245386807-bb43f82c33c4','cat'=>'Musyawarah','status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Jumat, 5 September 2026 · 19.30 WIB',     'judul'=>'Musyawarah Desa: Pembangunan Jalan Usaha Tani',    'desc'=>'Musdes membahas prioritas pembangunan jalan usaha tani dan anggaran Dana Desa Tahap II 2026.','loc'=>'Balai ' . ($setting->nama_desa ?? 'Desa Sukamaju')],
    ['img'=>'photo-1533900298318-6b8da08a523e','cat'=>'Pameran',  'status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Sabtu–Minggu, 20–21 September 2026 · 08.00 WIB','judul'=>'Bazaar & Pameran Produk UMKM ' . ($setting->nama_desa ?? 'Desa Sukamaju'),'desc'=>'Ajang promosi produk lokal: kopi, kerajinan, olahan pangan, dan kuliner khas warga desa.','loc'=>'Lapangan ' . ($setting->nama_desa ?? 'Desa Sukamaju')],
];
@endphp

<section class="section py-14 max-[640px]:py-10">
    <div class="container" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px">

        @foreach($agendas as $i => $ag)
        <a data-aos="fade-up" data-aos-delay="{{ $i * 100 }}" href="#"
           class="rounded-2xl overflow-hidden flex flex-col border transition-transform duration-300 hover:-translate-y-1"
           style="background:var(--paper);border-color:var(--line);box-shadow:0 2px 12px rgba(0,0,0,.06);text-decoration:none;color:inherit">

            {{-- Media --}}
            <div class="relative h-[200px] overflow-hidden">
                <img class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                     style="filter:saturate(.92) brightness(.82)"
                     src="https://images.unsplash.com/{{ $ag['img'] }}?q=80&w=800&auto=format&fit=crop"
                     alt="{{ $ag['judul'] }}">
                {{-- Kiri: kategori --}}
                <span class="absolute text-white text-xs font-bold rounded-full px-2.5 py-1"
                      style="top:10px;left:10px;background:rgba(8,24,18,.82);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.2)">
                    {{ $ag['cat'] }}
                </span>
                {{-- Kanan: status --}}
                <span class="absolute text-white text-xs font-bold rounded-full px-2.5 py-1"
                      style="top:10px;right:10px;background:{{ $ag['sc'] }}">
                    {{ $ag['status'] }}
                </span>
            </div>

            {{-- Body --}}
            <div class="p-5 flex flex-col flex-1">
                <p class="text-xs font-bold mb-1.5 flex items-center gap-1.5" style="color:var(--primary)">
                    <i class="fa-solid fa-calendar-day"></i> {{ $ag['tgl'] }}
                </p>
                <h3 class="text-lg font-extrabold leading-snug" style="color:var(--ink)">{{ $ag['judul'] }}</h3>
                <p class="text-sm mt-2 flex-1 line-clamp-2" style="color:var(--muted)">{{ $ag['desc'] }}</p>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full mt-3 self-start"
                      style="background:rgba(47,107,58,.1);color:var(--primary)">
                    <i class="fa-solid fa-location-dot"></i> {{ $ag['loc'] }}
                </span>
            </div>

        </a>
        @endforeach

    </div>
</section>

<section class="section tight py-[66px] max-[640px]:py-[42px]">
    <div class="container">
        <div class="cta" data-aos="fade-up">
            <div class="kicker !text-[#d9ecff]">Punya agenda?</div>
            <h2>Usulkan kegiatan untuk desa.</h2>
            <p class="mt-3.5">Hubungi pengurus BUMDes atau perangkat desa untuk mendaftarkan kegiatan unit / komunitas Anda di agenda desa.</p>
            <div class="flex flex-wrap items-center gap-3 mt-7">
                <a class="btn secondary" href="https://wa.me/628123456789" target="_blank" rel="noreferrer">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
