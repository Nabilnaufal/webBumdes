@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Admin')
@section('active', 'users')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-users"></i> Pengguna
    </a>
    <strong><i class="fa-solid fa-users me-1"></i> Kelola Pengguna Admin</strong>
</header>
@endsection

@section('content')
<div class="section-header flex items-end justify-between gap-6 mb-6 max-[640px]:block max-[640px]:mb-4">
    <div>
        <div class="kicker">Akses Panel</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Pengguna Admin</h1>
        <p class="mt-1 text-sm" style="color:var(--muted)">Kelola akun administrator dan pengelola konten portal desa.</p>
    </div>
    <a class="btn flex items-center gap-2 shrink-0" href="{{ route('admin.users.create') }}">
        <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
    </a>
</div>

{{-- Search & Filter Bar --}}
<form method="GET" action="{{ route('admin.users.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
    <div class="relative flex-1 min-w-[200px]">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none"></i>
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email pengguna..."
               class="input !pl-9 w-full" autocomplete="off">
    </div>
    <select name="role" class="select !w-auto min-w-[140px]">
        <option value="">Semua Role</option>
        <option value="admin" @selected($role === 'admin')>Admin</option>
        <option value="superadmin" @selected($role === 'superadmin')>Super Admin</option>
    </select>
    <button class="btn flex items-center gap-1.5" type="submit"><i class="fa-solid fa-filter"></i> Terapkan</button>
    @if ($search || $role)
        <a href="{{ route('admin.users.index') }}" class="btn ghost flex items-center gap-1.5"><i class="fa-solid fa-xmark"></i> Reset</a>
    @endif
</form>

<div class="card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
    @if ($users->isEmpty())
        <div class="p-8 text-center text-[var(--muted)]">Belum ada pengguna terdaftar.</div>
    @else
        <div class="table-wrap overflow-auto">
            <table class="table w-full text-left border-collapse">
                <thead>
                    <tr class="border-b" style="border-color:var(--line)">
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Nama Pengguna</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Email</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Role / Peran</th>
                        <th class="py-3 px-4 text-xs uppercase" style="color:var(--muted)">Terdaftar</th>
                        <th class="py-3 px-4 text-xs uppercase text-right" style="color:var(--muted)">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="divide-color:var(--line)">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 font-bold">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-[var(--primary)] font-bold flex items-center justify-center text-xs border border-emerald-200">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <span class="text-sm text-[var(--ink)]">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-sm text-[var(--muted)]">{{ $user->email }}</td>
                            <td class="py-3.5 px-4 text-sm">
                                <span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full {{ $user->isSuperAdmin() ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                    {{ $user->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-sm text-[var(--muted)]">{{ $user->created_at ? $user->created_at->translatedFormat('d M Y') : '-' }}</td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn ghost !py-1 !px-2.5 !text-xs">
                                    <i class="fa-solid fa-pen me-1"></i> Edit
                                </a>
                                @if (auth()->id() !== $user->id)
                                    <form class="inline" method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn !py-1 !px-2.5 !text-xs" style="background:#dc2626;color:#fff" type="submit">
                                            <i class="fa-solid fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="mt-6">{{ $users->links() }}</div>
        @endif
    @endif
</div>
@endsection
