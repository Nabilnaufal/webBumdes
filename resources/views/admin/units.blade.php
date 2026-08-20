@extends('layouts.admin')

@section('title', 'Kelola Unit Desa — Admin ' . ($setting->nama_desa ?? 'Sukamaju'))
@section('active', 'units')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.dashboard') }}">← Dashboard</a>
    <strong>Kelola Unit Desa</strong>
</header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-8 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px]">
    <div>
        <div class="kicker">Kelembagaan</div>
        <h1>Unit {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h1>
        <p class="mt-2 text-sm text-[var(--muted)]">Kelola daftar lembaga, penanggung jawab, dan program kerja unit desa.</p>
    </div>
    <a class="btn flex items-center gap-2" href="{{ route('admin.units.create') }}">
        <i class="fa-solid fa-plus"></i>
        <span>Tambah Unit Desa</span>
    </a>
</div>

<!-- Card + Photo CRUD Grid -->
<div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[1024px]:grid-cols-3 gap-5">
    
    <!-- Unit 1 -->
    <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
        <div>
            <div class="media relative h-[180px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop" alt="BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}">
                <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">Ekonomi</span>
            </div>
            <div class="card-body p-5">
                <h3 class="text-lg font-bold text-[var(--ink)]">BUMDes {{ $setting->nama_desa ?? 'Sukamaju' }}</h3>
                <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Ketua: Rizal Hidayat
                </p>
                <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">Mengelola unit usaha pertokoan desa, lapangan kerja, dan kemitraan ekonomi warga.</p>
                
            </div>
        </div>
        <div class="card-footer p-4 pt-0 flex items-center justify-between  mt-3">
            <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" onclick="if(confirm('Yakin ingin menghapus unit ini?')) alert('Unit berhasil dihapus.');">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>

    <!-- Unit 2 -->
    <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
        <div>
            <div class="media relative h-[180px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?q=80&w=800&auto=format&fit=crop" alt="PKK {{ $setting->nama_desa ?? 'Desa Sukamaju' }}">
                <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">Sosial & Keluarga</span>
            </div>
            <div class="card-body p-5">
                <h3 class="text-lg font-bold text-[var(--ink)]">PKK {{ $setting->nama_desa ?? 'Desa Sukamaju' }}</h3>
                <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Ketua: Sari Wulandari
                </p>
                <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">Program pemberdayaan keluarga, kesehatan balita, dan pelatihan kriya ibu-ibu.</p>
              
            </div>
        </div>
        <div class="card-footer p-4 pt-0 flex items-center justify-between  mt-3">
            <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" onclick="if(confirm('Yakin ingin menghapus unit ini?')) alert('Unit berhasil dihapus.');">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>

    <!-- Unit 3 -->
    <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
        <div>
            <div class="media relative h-[180px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=800&auto=format&fit=crop" alt="Karang Taruna">
                <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">Kepemudaan</span>
            </div>
            <div class="card-body p-5">
                <h3 class="text-lg font-bold text-[var(--ink)]">Karang Taruna</h3>
                <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Ketua: Fajar Nugraha
                </p>
                <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">Wadah pemuda berkreasi, turnamen olahraga, dan aksi tanggap bencana desa.</p>
                
            </div>
        </div>
       <div class="card-footer p-4 pt-0 flex items-center justify-between  mt-3">
            <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" onclick="if(confirm('Yakin ingin menghapus unit ini?')) alert('Unit berhasil dihapus.');">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>

    <!-- Unit 4 -->
    <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
        <div>
            <div class="media relative h-[180px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=800&auto=format&fit=crop" alt="Posyandu Desa">
                <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">Kesehatan</span>
            </div>
            <div class="card-body p-5">
                <h3 class="text-lg font-bold text-[var(--ink)]">Posyandu Desa</h3>
                <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Penanggung Jawab: Dr. Anita
                </p>
                <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">Layanan pemeriksaan gizi rutin, imunisasi balita, dan penyuluhan lansia.</p>
                
            </div>
        </div>
       <div class="card-footer p-4 pt-0 flex items-center justify-between  mt-3">
            <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" onclick="if(confirm('Yakin ingin menghapus unit ini?')) alert('Unit berhasil dihapus.');">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>

    <!-- Unit 5 -->
    <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
        <div>
            <div class="media relative h-[180px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=800&auto=format&fit=crop" alt="Gapoktan {{ $setting->nama_desa ?? 'Sukamaju' }}">
                <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">Pertanian</span>
            </div>
            <div class="card-body p-5">
                <h3 class="text-lg font-bold text-[var(--ink)]">Gapoktan {{ $setting->nama_desa ?? 'Sukamaju' }}</h3>
                <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Ketua: Pak Sutrisno
                </p>
                <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">Gabungan kelompok tani untuk penyaluran pupuk, irigasi, dan modernisasi tani.</p>
                
            </div>
        </div>
      <div class="card-footer p-4 pt-0 flex items-center justify-between  mt-3">
            <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" onclick="if(confirm('Yakin ingin menghapus unit ini?')) alert('Unit berhasil dihapus.');">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>

    <!-- Unit 6 -->
    <div class="card overflow-hidden rounded-2xl border border-[var(--line)] bg-white shadow-sm flex flex-col justify-between">
        <div>
            <div class="media relative h-[180px] w-full overflow-hidden">
                <img class="w-full h-full object-cover saturate-[.95] brightness-[.88]" src="https://images.unsplash.com/photo-1556742049-0a67daf40955?q=80&w=800&auto=format&fit=crop" alt="Koperasi Warga">
                <span class="badge absolute left-3 top-3 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-2.5 py-1 text-xs font-bold rounded-full border border-white/20">Keuangan Warga</span>
            </div>
            <div class="card-body p-5">
                <h3 class="text-lg font-bold text-[var(--ink)]">Koperasi Warga</h3>
                <p class="text-xs font-semibold text-[var(--muted)] mt-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i> Ketua: Hj. Zubaidah
                </p>
                <p class="text-sm text-[var(--muted)] mt-2.5 line-clamp-2">Layanan simpan pinjam modal usaha dan distribusi sembako murah warga desa.</p>
                
            </div>
        </div>
        <div class="card-footer p-4 pt-0 flex items-center justify-between  mt-3">
            <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.create') }}">
                <i class="fa-solid fa-pen-to-square"></i> Edit
            </a>
            <button class="btn !bg-rose-600 hover:!bg-rose-700 !text-white !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" onclick="if(confirm('Yakin ingin menghapus unit ini?')) alert('Unit berhasil dihapus.');">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </div>
    </div>

</div>
@endsection

