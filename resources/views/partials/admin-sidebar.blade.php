<aside class="admin-sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">DS</span><span>Desa Marindal 2<small>Panel Admin</small></span></a>
    <nav class="admin-nav">
        <a @class(['active' => $activePage === 'dashboard']) href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
        <a @class(['active' => $activePage === 'units']) href="{{ route('admin.units.index') }}">✦ &nbsp; Unit Desa</a>
        <a @class(['active' => $activePage === 'umkm']) href="{{ route('admin.umkm.index') }}">▤ &nbsp; UMKM</a>
        <a @class(['active' => $activePage === 'users']) href="{{ route('admin.users.index') }}">◉ &nbsp; Users</a>
        <a @class(['active' => $activePage === 'settings']) href="{{ route('admin.settings') }}">⚙ &nbsp; Settings</a>
    </nav>
    <a class="btn light mt-7 mx-2.5 mb-0" href="{{ route('home') }}">Lihat website ↗</a>
</aside>
