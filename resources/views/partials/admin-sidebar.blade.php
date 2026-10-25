<aside id="admin-sidebar" class="admin-sidebar" aria-label="Menu administrasi">
    <div>
        <div class="admin-drawer-head">
            <button class="admin-drawer-close" type="button" aria-label="Tutup menu">×</button>
            <div class="admin-drawer-identity">
                <span>Panel {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}</span>
                <strong>{{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}</strong>
            </div>
        </div>

        <a class="brand" href="{{ route('admin.dashboard') }}">
            {{--<span class="brand-mark">DS</span>--}}
            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Bumdes" class="brand-mark">
            <span>{{ $setting->nama_desa ?? 'Bumdes Marindal 2' }}<small>Panel {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}</small></span>
        </a>
        <nav class="admin-nav">
            <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>

            @if (auth()->user()->isSuperAdmin())
                <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users.index') }}"><i class="fa-solid fa-users me-2"></i> Users</a>
                <a @class(['active' => $activePage === 'profile']) href="{{ route('admin.profile') }}"><i class="fa-solid fa-user-gear me-2"></i> Profile</a>
                <a @class(['active' => $activePage === 'setting']) href="{{ route('admin.settings') }}"><i class="fa-solid fa-gear me-2"></i> Settings</a>
            @else
                <a @class(['active' => $activePage === 'umkm']) href="{{ route('admin.umkm.index') }}"><i class="fa-solid fa-store me-2"></i> UMKM</a>
                <a @class(['active' => $activePage === 'bumdes-products']) href="{{ route('admin.bumdes-products.index') }}"><i class="fa-solid fa-box-open me-2"></i> Produk Bumdes</a>
                <a @class(['active' => $activePage === 'agenda']) href="{{ route('admin.agenda.index') }}"><i class="fa-solid fa-newspaper me-2"></i> Berita Bumdesa</a>
                <a @class(['active' => $activePage === 'profile']) href="{{ route('admin.profile') }}"><i class="fa-solid fa-user-gear me-2"></i> Profile</a>
            @endif
        </nav>
    </div>

    <div class="sidebar-footer mt-auto pt-4 border-t border-[var(--line)] space-y-2">
        <div class="px-3 py-2 rounded-xl bg-white/5 border border-[var(--line)] mb-2">
            <div class="text-xs font-bold truncate text-[var(--ink)]">{{ auth()->user()->name }}</div>
            <div class="text-[11px] text-[var(--muted)] truncate">{{ auth()->user()->email }}</div>
            <span class="inline-block mt-1 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full {{ auth()->user()->isSuperAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
            </span>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn !bg-rose-500/10 !text-rose-600 hover:!bg-rose-600 hover:!text-white border border-rose-200/60 w-full flex items-center justify-center gap-2 !py-2.5 !text-xs font-bold rounded-xl transition-all cursor-pointer">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
        <a class="btn light w-full flex items-center justify-center gap-1.5 !py-2.5 !text-xs font-bold rounded-xl" href="{{ route('home') }}">
            Lihat website <i class="fa-solid fa-arrow-up-right-from-square text-xs ms-1"></i>
        </a>
    </div>
</aside>
