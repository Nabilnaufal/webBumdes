@extends('layouts.admin')

@section('title', 'Kelola UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
  <button class="admin-menu" aria-label="Buka sidebar">☰</button>
  <input class="input max-w-[320px]" placeholder="Cari UMKM...">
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
  <div class="actions flex items-center gap-3">
    <a class="btn flex items-center gap-2" href="{{ route('admin.umkm.create') }}">
      <i class="fa-solid fa-plus"></i> Tambah UMKM
    </a>
  </div>
</div>

<div class="card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
  <div class="form-grid mb-6 grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5">
    <input class="input" placeholder="Cari nama usaha...">
    <select class="select">
      <option>Semua kategori</option>
      <option>Kuliner</option>
      <option>Kerajinan</option>
      <option>Olahan Pangan</option>
      <option>Jasa</option>
    </select>
  </div>
  <div class="table-wrap overflow-auto">
    <table class="table w-full text-left border-collapse">
      <thead>
        <tr class="border-b" style="border-color:var(--line)">
          <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider" style="color:var(--muted)">Nama Usaha</th>
          <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider" style="color:var(--muted)">Kategori</th>
          <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider" style="color:var(--muted)">Pemilik</th>
          <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider" style="color:var(--muted)">Jumlah Produk</th>
          <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider" style="color:var(--muted)">Status</th>
          <th class="py-3 px-4 font-bold text-xs uppercase tracking-wider text-right" style="color:var(--muted)">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y" style="divide-color:var(--line)">
        @php
        $umkmList = [
          ['slug' => 'kopi-lereng-sukamaju', 'nama' => 'Kopi Lereng Sukamaju', 'kat' => 'Kuliner', 'pemilik' => 'Andi Pratama', 'produk' => 8, 'status' => 'Aktif'],
          ['slug' => 'anyaman-rasa', 'nama' => 'Anyaman Rasa', 'kat' => 'Kerajinan', 'pemilik' => 'Siti Aminah', 'produk' => 12, 'status' => 'Aktif'],
          ['slug' => 'rasa-kebun', 'nama' => 'Rasa Kebun', 'kat' => 'Olahan Pangan', 'pemilik' => 'Lina Wulandari', 'produk' => 6, 'status' => 'Aktif'],
          ['slug' => 'kayu-kita', 'nama' => 'Kayu Kita', 'kat' => 'Kerajinan', 'pemilik' => 'Budi Santoso', 'produk' => 4, 'status' => 'Aktif'],
        ];
        @endphp

        @foreach($umkmList as $item)
        <tr>
          <td class="py-3.5 px-4 font-bold">
            <a href="{{ route('admin.umkm.show', $item['slug']) }}" class="hover:underline text-[var(--primary)] flex items-center gap-2">
              <i class="fa-solid fa-store text-xs"></i> {{ $item['nama'] }}
            </a>
          </td>
          <td class="py-3.5 px-4 text-sm">{{ $item['kat'] }}</td>
          <td class="py-3.5 px-4 text-sm">{{ $item['pemilik'] }}</td>
          <td class="py-3.5 px-4 text-sm">
            <span class="inline-flex items-center gap-1 font-bold text-xs px-2.5 py-0.5 rounded-full" style="background:rgba(47,107,58,.1);color:var(--primary)">
              <i class="fa-solid fa-box-open text-[10px]"></i> {{ $item['produk'] }} Produk
            </span>
          </td>
          <td class="py-3.5 px-4 text-sm">
            <span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full" style="background:#16a34a;color:#fff">
              {{ $item['status'] }}
            </span>
          </td>
          <td class="py-3.5 px-4 text-sm text-right whitespace-nowrap">
            <a href="{{ route('admin.umkm.show', $item['slug']) }}" class="btn ghost !py-1 !px-2.5 !text-xs inline-flex items-center gap-1 me-1">
              <i class="fa-solid fa-eye"></i> Detail & Produk
            </a>
            <a href="{{ route('admin.umkm.edit', $item['slug']) }}" class="btn ghost !py-1 !px-2.5 !text-xs inline-flex items-center gap-1 me-1">
              <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !py-1 !px-2.5 !text-xs inline-flex items-center gap-1" style="background:#dc2626;color:#fff" onclick="if(confirm('Hapus UMKM ini?')) alert('UMKM dihapus.');">
              <i class="fa-solid fa-trash"></i> Hapus
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="pagination flex items-center justify-end gap-2 mt-6">
    <span class="page-btn active">1</span>
    <span class="page-btn">2</span>
    <span class="page-btn">→</span>
  </div>
</div>
@endsection

