@extends('layouts.admin')

@section('title', 'Tambah UMKM - Admin')
@section('active', 'umkm')

@section('topbar')
<header class="admin-topbar">
          <a href="{{ route('admin.umkm.index') }}">← Kembali</a>
          <strong>Tambah UMKM</strong>
        </header>
@endsection

@section('content')
<form>
            <div class="card card-body p-[var(--panel-padding)]">
              <div class="kicker">Data usaha</div>
              <h1>Profil UMKM baru</h1>
              <div class="form-grid mt-[26px] grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
                <div class="form-field">
                  <label class="label">Nama usaha</label>
                  <input class="input" placeholder="Contoh: Kopi Lereng">
                </div>
                <div class="form-field">
                  <label class="label">Kategori</label>
                  <select class="select">
                    <option>Pilih kategori</option>
                    <option>Kuliner</option>
                    <option>Kerajinan</option>
                    <option>Olahan Pangan</option>
                    <option>Jasa</option>
                  </select>
                </div>
                <div class="form-field">
                  <label class="label">Nama pemilik</label>
                  <input class="input" placeholder="Contoh: Andi Pratama">
                </div>
                <div class="form-field">
                  <label class="label">Alamat</label>
                  <input class="input" placeholder="Contoh: Dusun Mekar">
                </div>
                <div class="form-field full col-span-full">
                  <label class="label">Deskripsi usaha</label>
                  <textarea class="textarea" placeholder="Ceritakan usaha ini..."></textarea>
                </div>
                <div class="form-field full col-span-full">
                  <label class="label">Foto sampul</label>
                  <input class="input" type="file">
                  <div class="map !min-h-[150px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">Preview gambar</div>
                </div>
                <div class="form-field">
                  <label class="label">Status</label>
                  <label><input type="radio" name="status" checked> Aktif</label>
                  <label><input type="radio" name="status"> Draft</label>
                </div>
                <div class="form-field">
                  <label class="label">Tampilkan di beranda</label>
                  <label><input type="checkbox"> Ya, tampilkan</label>
                </div>
              </div>
            </div>
            <div class="card card-body mt-[28px] p-[var(--panel-padding)]">
              <div class="section-header !mb-[18px] flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
                <div>
                  <div class="kicker">Produk UMKM</div>
                  <h2>Produk yang dijual</h2>
                  <p class="mt-[10px]">Isi produk awal milik UMKM ini. Produk lain bisa ditambahkan lagi dari menu kelola produk.</p>
                </div>
                <a class="btn ghost" href="{{ route('admin.products.create', 'kopi-lereng-sukamaju') }}">+ Tambah produk lain</a>
              </div>
              <div class="grid grid-2 gap-[18px] min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2">
                <div class="card card-body p-[var(--panel-padding)]">
                  <h3>Produk 1</h3>
                  <div class="form-grid mt-[18px] grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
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
                      <div class="map !min-h-[130px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">Preview foto produk</div>
                    </div>
                    <div class="form-field full col-span-full">
                      <label class="label">Deskripsi produk</label>
                      <textarea class="textarea" placeholder="Tuliskan bahan, ukuran, varian, atau keunggulan produk..."></textarea>
                    </div>
                  </div>
                </div>
                <div class="card card-body p-[var(--panel-padding)]">
                  <h3>Produk 2</h3>
                  <div class="form-grid mt-[18px] grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
                    <div class="form-field">
                      <label class="label">Nama produk</label>
                      <input class="input" placeholder="Contoh: Drip Bag 10 Sachet">
                    </div>
                    <div class="form-field">
                      <label class="label">Harga</label>
                      <input class="input" placeholder="Rp55.000">
                    </div>
                    <div class="form-field">
                      <label class="label">Satuan</label>
                      <input class="input" placeholder="10 sachet / paket">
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
                      <div class="map !min-h-[130px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">Preview foto produk</div>
                    </div>
                    <div class="form-field full col-span-full">
                      <label class="label">Deskripsi produk</label>
                      <textarea class="textarea" placeholder="Tuliskan bahan, ukuran, varian, atau keunggulan produk..."></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
              <a class="btn ghost" href="{{ route('admin.umkm.index') }}">Batal</a>
              <button class="btn" type="button">Simpan UMKM & Produk</button>
            </div>
          </form>
@endsection
