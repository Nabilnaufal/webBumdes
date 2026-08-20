<aside class="admin-sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">DS</span><span>Desa Marindal 2<small>Panel Admin</small></span></a>
    <nav class="admin-nav">
        <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
        <a @class(['active' => $activePage === 'units']) href="{{ route('admin.units.index') }}"><i class="fa-solid fa-sitemap me-2"></i> Unit Desa</a>
        <a @class(['active' => $activePage === 'umkm']) href="{{ route('admin.umkm.index') }}"><i class="fa-solid fa-store me-2"></i> UMKM</a>
        <a @class(['active' => $activePage === 'agenda']) href="{{ route('admin.agenda.index') }}"><i class="fa-solid fa-calendar-days me-2"></i> Agenda</a>
        <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users.index') }}"><i class="fa-solid fa-users me-2"></i> Users</a>
        <a @class(['active' => $activePage === 'settings']) href="{{ route('admin.settings') }}"><i class="fa-solid fa-gear me-2"></i> Settings</a>
    </nav>
    <a class="btn light mt-7 mx-2.5 mb-0" href="{{ route('home') }}">Lihat website <i class="fa-solid fa-arrow-up-right-from-square text-xs ms-1"></i></a>
</aside>


