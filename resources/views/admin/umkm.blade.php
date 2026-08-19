@extends('layouts.admin')

@section('title', 'Kelola UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
          <button class="admin-menu">☰</button>
          <input class="input max-w-[320px]" placeholder="Cari UMKM...">
          <strong>Admin Unit & UMKM</strong>
        </header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
            <div>
              <div class="kicker">Konten lokal</div>
              <h1>Kelola UMKM</h1>
              <p class="mt-[10px]">86 usaha terdaftar, 142 produk aktif.</p>
            </div>
            <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
              <a class="btn ghost" href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}">+ Tambah Produk</a>
              <a class="btn" href="{{ route('admin.umkm.create') }}">+ Tambah UMKM</a>
            </div>
          </div>
          <div class="card card-body p-[var(--panel-padding)]">
            <div class="form-grid mb-[24px] grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
              <input class="input" placeholder="Cari nama usaha...">
              <select class="select">
                <option>Semua kategori</option>
                <option>Kuliner</option>
                <option>Kerajinan</option>
                <option>Olahan Pangan</option>
              </select>
            </div>
            <div class="table-wrap overflow-auto">
              <table class="table">
                <thead>
                  <tr>
                    <th>Nama usaha</th>
                    <th>Kategori</th>
                    <th>Pemilik</th>
                    <th>Produk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Kopi Lereng Sukamaju</td>
                    <td>Kuliner</td>
                    <td>Andi Pratama</td>
                    <td>8 produk</td>
                    <td><span class="badge">Aktif</span></td>
                    <td><a href="{{ route('admin.umkm.create') }}">Edit</a> · <a href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}">Produk</a> · <a href="#">Hapus</a></td>
                  </tr>
                  <tr>
                    <td>Anyaman Rasa</td>
                    <td>Kerajinan</td>
                    <td>Siti Aminah</td>
                    <td>12 produk</td>
                    <td><span class="badge">Aktif</span></td>
                    <td><a href="{{ route('admin.umkm.create') }}">Edit</a> · <a href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}">Produk</a> · <a href="#">Hapus</a></td>
                  </tr>
                  <tr>
                    <td>Rasa Kebun</td>
                    <td>Olahan Pangan</td>
                    <td>Lina Wulandari</td>
                    <td>6 produk</td>
                    <td><span class="badge">Aktif</span></td>
                    <td><a href="{{ route('admin.umkm.create') }}">Edit</a> · <a href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}">Produk</a> · <a href="#">Hapus</a></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="pagination flex items-center justify-end gap-2 mt-[22px] max-[640px]:justify-start max-[640px]:flex-wrap">
              <span class="page-btn active">1</span>
              <span class="page-btn">2</span>
              <span class="page-btn">→</span>
            </div>
          </div>
@endsection
