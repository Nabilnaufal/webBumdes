@extends('layouts.admin')

@section('title', 'Agenda — Admin')
@section('active', 'agenda')

@section('topbar')
<header class="admin-topbar">
    <button class="admin-menu" aria-label="Buka sidebar">☰</button>
    <strong><i class="fa-solid fa-calendar-days me-1"></i> Agenda & Kegiatan</strong>
</header>
@endsection

@section('content')
<div class="flex items-start justify-between gap-4 mb-6">
    <div>
        <div class="kicker">Kegiatan Desa</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Agenda & Jadwal Kegiatan</h1>
        <p class="text-sm mt-1" style="color:var(--muted)">Kelola jadwal rapat, pelatihan, panen, dan acara BUMDes / unit desa lainnya.</p>
    </div>
    <a class="btn flex items-center gap-2 shrink-0" href="{{ route('admin.agenda.create') }}">
        <i class="fa-solid fa-plus"></i> Tambah Agenda
    </a>
</div>

<div class="flex flex-wrap items-center gap-2 mb-6">
    <button class="btn text-xs">Semua</button>
    <button class="btn ghost text-xs">Akan Datang</button>
    <button class="btn ghost text-xs">Berlangsung</button>
    <button class="btn ghost text-xs">Selesai</button>
</div>

@php
$agendas = [
    ['img'=>'photo-1560472354-b33ff0c44a43','cat'=>'Rapat',      'status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Sabtu, 24 Agustus 2026 · 09.00 WIB',         'judul'=>'Rapat Koordinasi Pengurus BUMDes Kuartal III',   'desc'=>'Evaluasi pencapaian program, penyusunan RAB, dan pembahasan pengembangan unit pertokoan desa.','loc'=>'Balai ' . ($setting->nama_desa ?? 'Desa Sukamaju'),'peserta'=>'Pengurus BUMDes'],
    ['img'=>'photo-1605000797499-95a51c5269ae','cat'=>'Panen',    'status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Minggu, 1 September 2026 · 06.00 WIB',        'judul'=>'Panen Raya Gabungan Kelompok Tani Gapoktan',     'desc'=>'Panen serentak padi sawah musim tanam ketiga bersama warga, diikuti distribusi ke koperasi desa.','loc'=>'Sawah Blok B – Dusun Mekar','peserta'=>'Gapoktan + Warga'],
    ['img'=>'photo-1552664730-d307ca884978','cat'=>'Pelatihan',  'status'=>'Berlangsung','sc'=>'#3b82f6','tgl'=>'Senin–Rabu, 18–20 Agustus 2026 · 08.00 WIB',  'judul'=>'Pelatihan Digital Marketing untuk Pelaku UMKM', 'desc'=>'Workshop intensif pemasaran digital, foto produk, dan pengelolaan toko online bagi mitra UMKM BUMDes.','loc'=>'Gedung BUMDes Lt. 2','peserta'=>'30 Pelaku UMKM'],
    ['img'=>'photo-1488521787991-ed7bbaae773c','cat'=>'Kesehatan','status'=>'Selesai',    'sc'=>'#94a3b8','tgl'=>'Rabu, 7 Agustus 2026 · 07.30 WIB',           'judul'=>'Posyandu Balita & Ibu Hamil Bulan Agustus',     'desc'=>'Pemeriksaan berat badan, imunisasi rutin, dan konsultasi gizi ibu hamil dan ibu menyusui.','loc'=>'Polindes ' . ($setting->nama_desa ?? 'Desa Sukamaju'),'peserta'=>'Ibu & Balita'],
    ['img'=>'photo-1517245386807-bb43f82c33c4','cat'=>'Musyawarah','status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Jumat, 5 September 2026 · 19.30 WIB',      'judul'=>'Musyawarah Desa: Pembangunan Jalan Usaha Tani', 'desc'=>'Musdes membahas prioritas pembangunan jalan usaha tani dan anggaran Dana Desa Tahap II 2026.','loc'=>'Balai ' . ($setting->nama_desa ?? 'Desa Sukamaju'),'peserta'=>'Perangkat + Warga'],
    ['img'=>'photo-1533900298318-6b8da08a523e','cat'=>'Pameran',  'status'=>'Akan Datang','sc'=>'#16a34a','tgl'=>'Sabtu–Minggu, 20–21 September 2026 · 08.00 WIB','judul'=>'Bazaar & Pameran Produk UMKM ' . ($setting->nama_desa ?? 'Desa Sukamaju'), 'desc'=>'Ajang promosi produk lokal: kopi, kerajinan, olahan pangan, dan kuliner khas warga desa.','loc'=>'Lapangan ' . ($setting->nama_desa ?? 'Desa Sukamaju'),'peserta'=>'Terbuka untuk Umum'],
];
@endphp

{{-- Grid max 3 kolom --}}
<div class="grid gap-5" style="grid-template-columns:repeat(3,1fr)">

    @foreach($agendas as $ag)
    <div class="rounded-2xl overflow-hidden flex flex-col bg-white border"
         style="border-color:var(--line);box-shadow:0 2px 12px rgba(0,0,0,.06)">

        {{-- Foto --}}
        <div class="relative overflow-hidden" style="height:165px">
            <img class="w-full h-full object-cover"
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
        <div class="p-4 flex flex-col flex-1">
            <p class="text-xs font-bold mb-1 flex items-center gap-1.5" style="color:var(--primary)">
                <i class="fa-solid fa-calendar-day"></i> {{ $ag['tgl'] }}
            </p>
            <h3 class="font-extrabold leading-snug mb-1.5" style="font-size:.97rem;color:var(--ink)">
                {{ $ag['judul'] }}
            </h3>
            <p class="text-sm flex-1 line-clamp-2" style="color:var(--muted)">{{ $ag['desc'] }}</p>
            <div class="flex flex-wrap gap-1.5 mt-3">
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-1 rounded-full"
                      style="background:rgba(47,107,58,.1);color:var(--primary)">
                    <i class="fa-solid fa-location-dot"></i> {{ $ag['loc'] }}
                </span>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2.5 py-1 rounded-full"
                      style="background:rgba(47,107,58,.1);color:var(--primary)">
                    <i class="fa-solid fa-users"></i> {{ $ag['peserta'] }}
                </span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between px-4 py-3 mb-4">
            <a class="btn ghost text-xs flex items-center gap-1.5 py-1.5 px-3"
               href="{{ route('admin.agenda.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn text-xs flex items-center gap-1.5 py-1.5 px-3"
                    style="background:#dc2626;color:#fff"
                    onclick="confirm('Hapus agenda ini?')">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>
    @endforeach

</div>
@endsection
