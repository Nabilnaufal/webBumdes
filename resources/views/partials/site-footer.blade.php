<footer class="footer">
    <div class="container">
        <div class="footer-grid grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-[1.4fr_1fr_1fr_1fr] gap-[26px] min-[641px]:gap-[38px]">
            <div><a class="brand" href="{{ route('home') }}"><span class="brand-mark">DS</span><span>Unit & UMKM<small>{{ $setting->nama_desa ?? 'Desa Sukamaju' }}</small></span></a><p class="mt-[18px]">{{ $setting->alamat ?? 'Jl. Raya Sukamaju No. 1, Kecamatan Makmur.' }}</p></div>
            <div><h3>Jelajah</h3><ul><li><a href="{{ route('units.index') }}">Unit Desa</a></li><li><a href="{{ route('umkm.index') }}">UMKM</a></li></ul></div>
            <div><h3>Detail</h3><ul><li><a href="{{ route('units.show', 'bumdes-sukamaju') }}">Detail Unit</a></li><li><a href="{{ route('umkm.show', 'kopi-lereng-sukamaju') }}">Detail UMKM</a></li></ul></div>
            <div><h3>Admin</h3><ul><li><a href="{{ route('admin.dashboard') }}">Login Admin</a></li><li><a href="mailto:{{ $setting->email ?? 'halo@desasukamaju.id' }}">{{ $setting->email ?? 'halo@desasukamaju.id' }}</a></li></ul></div>
        </div>
        <div class="footer-bottom flex justify-between gap-5 pt-5 mt-[42px] border-t border-white/12 text-[0.82rem] max-[640px]:block max-[640px]:mt-7 max-[640px]:[&_p+p]:mt-2"><p>© {{ now()->year }} Pemerintah {{ $setting->nama_desa ?? 'Desa Sukamaju' }}.</p><p>Website Unit Desa & UMKM</p></div>
    </div>
</footer>
