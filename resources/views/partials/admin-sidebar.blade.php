<aside class="admin-sidebar">
    <div>
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">DS</span><span>{{ $setting->nama_desa ?? 'Desa Marindal 2' }}<small>Panel Admin</small></span></a>
        <nav class="admin-nav">
            <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
            <a @class(['active' => $activePage === 'units']) href="{{ route('admin.units.index') }}"><i class="fa-solid fa-sitemap me-2"></i> Unit Desa</a>
            <a @class(['active' => $activePage === 'umkm']) href="{{ route('admin.umkm.index') }}"><i class="fa-solid fa-store me-2"></i> UMKM</a>
            <a @class(['active' => $activePage === 'agenda']) href="{{ route('admin.agenda.index') }}"><i class="fa-solid fa-calendar-days me-2"></i> Agenda</a>
            <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users.index') }}"><i class="fa-solid fa-users me-2"></i> Users</a>
            <a @class(['active' => $activePage === 'settings']) href="{{ route('admin.settings') }}"><i class="fa-solid fa-gear me-2"></i> Settings</a>
        </nav>
    </div>

    <div class="sidebar-footer mt-auto pt-4 border-t border-[var(--line)] space-y-2">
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


