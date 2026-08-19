@extends('layouts.admin')

@section('title', 'Tambah Produk UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
          <a href="{{ route('admin.umkm.index') }}">← Kembali</a>
          <strong>Tambah Produk UMKM</strong>
        </header>
@endsection

@section('content')
<div class="card card-body p-[var(--panel-padding)]">
            <div class="kicker">Katalog produk</div>
            <h1>Tambah produk</h1>
            <form class="mt-[26px]">
              <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
                <div class="form-field">
                  <label class="label">Pilih UMKM</label>
                  <select class="select">
                    <option>Kopi Lereng Sukamaju</option>
                    <option>Anyaman Rasa</option>
                    <option>Rasa Kebun</option>
                    <option>Kayu Kita</option>
                  </select>
                </div>
                <div class="form-field">
                  <label class="label">Kategori produk</label>
                  <select class="select">
                    <option>Kuliner</option>
                    <option>Kerajinan</option>
                    <option>Olahan Pangan</option>
                    <option>Jasa</option>
                  </select>
                </div>
                <div class="form-field">
                  <label class="label">Nama produk</label>
                  <input class="input" placeholder="Contoh: Kopi Arabika Gayo">
                </div>
                <div class="form-field">
                  <label class="label">Harga</label>
                  <input class="input" placeholder="Rp85.000">
                </div>
                <div class="form-field">
                  <label class="label">Satuan</label>
                  <input class="input" placeholder="250 gram / pcs / paket">
                </div>
                <div class="form-field">
                  <label class="label">Status produk</label>
                  <select class="select">
                    <option>Tampil</option>
                    <option>Draft</option>
                    <option>Stok habis</option>
                  </select>
                </div>
                <div class="form-field full col-span-full">
                  <label class="label">Foto produk</label>
                  <input class="input" type="file">
                  <div class="map !min-h-[180px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">Preview foto produk</div>
                </div>
                <div class="form-field full col-span-full">
                  <label class="label">Deskripsi produk</label>
                  <textarea class="textarea" placeholder="Tuliskan bahan, ukuran, varian, atau keunggulan produk..."></textarea>
                </div>
                <div class="form-field">
                  <label class="label">Tampilkan di beranda</label>
                  <label><input type="checkbox"> Ya, tampilkan sebagai produk unggulan</label>
                </div>
                <div class="form-field">
                  <label class="label">Urutan tampil</label>
                  <input class="input" type="number" value="1">
                </div>
              </div>
              <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <a class="btn ghost" href="{{ route('admin.umkm.index') }}">Batal</a>
                <button class="btn" type="button">Simpan Produk</button>
              </div>
            </form>
          </div>
@endsection
