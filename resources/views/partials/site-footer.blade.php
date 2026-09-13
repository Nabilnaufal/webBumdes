<footer class="footer">
    <div class="container">
        <div class="footer-grid grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-[1.4fr_1fr_1fr_1fr] gap-[26px] min-[641px]:gap-[38px]">
            <div><a class="brand" href="{{ route('home') }}"><span class="brand-mark">@if($setting->logo)<img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Bumdes" class="h-8 w-8 object-contain">@else DS @endif</span><span>Bumdes Desa Marindal<small>{{ $setting->nama_desa ?? 'Bumdes Desa Marindal' }}</small></span></a><p class="mt-[18px]">{{ $setting->alamat ?? 'Jl. Raya Marindal 2 No. 1, Medan.' }}</p></div>
            <div><h3>Jelajah</h3><ul><li><a href="{{ route('umkm.index') }}">Toko UMKM</a></li><li><a href="{{ route('agenda.index') }}">Berita Bumdesa</a></li></ul></div>
            <div><h3>Sosial Media</h3><ul class="grid gap-2 text-sm"><li><a class="flex items-center gap-2" aria-label="TikTok" href="{{ $setting->tiktok_url ?: '#' }}" target="_blank" rel="noreferrer"><i class="fa-brands fa-tiktok text-lg"></i><span>{{ $setting->tiktok_username ?: 'TikTok' }}</span></a></li><li><a class="flex items-center gap-2" aria-label="Facebook" href="{{ $setting->facebook_url ?: '#' }}" target="_blank" rel="noreferrer"><i class="fa-brands fa-facebook text-lg"></i><span>{{ $setting->facebook_username ?: 'Facebook' }}</span></a></li><li><a class="flex items-center gap-2" aria-label="Instagram" href="{{ $setting->instagram_url ?: '#' }}" target="_blank" rel="noreferrer"><i class="fa-brands fa-instagram text-lg"></i><span>{{ $setting->instagram_username ?: 'Instagram' }}</span></a></li></ul></div>
            <div><h3>Kontak</h3><ul><li><a href="mailto:{{ $setting->email ?? 'halo@desamarindal2.id' }}">{{ $setting->email ?? 'halo@desamarindal2.id' }}</a></li></ul></div>
        </div>
        <div class="footer-bottom flex justify-between gap-5 pt-5 mt-[42px] border-t border-white/12 text-[0.82rem] max-[640px]:block max-[640px]:mt-7 max-[640px]:[&_p+p]:mt-2"><p>© {{ now()->year }} Bumdes Desa Marindal.</p><p>Website Bumdes dan UMKM</p></div>
    </div>
</footer>
