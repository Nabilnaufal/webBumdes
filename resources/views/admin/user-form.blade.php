@extends('layouts.admin')

@section('title', isset($user) ? 'Edit Pengguna — Admin' : 'Tambah Pengguna Baru — Admin')
@section('active', 'users')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Pengguna
        </a>
        <strong><i class="fa-solid fa-user me-1"></i> {{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</strong>
    </header>
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
        <div class="kicker">Akses panel</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">
            <i class="fa-solid fa-user-gear me-2 text-[var(--primary)]"></i>
            {{ isset($user) ? 'Edit Data Pengguna' : 'Tambah Pengguna Admin Baru' }}
        </h1>
        <p class="mt-1 text-sm mb-6" style="color:var(--muted)">
            {{ isset($user) ? 'Perbarui profil dan wewenang pengguna admin portal.' : 'Daftarkan pengguna baru untuk mengelola portal desa.' }}
        </p>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <strong class="font-bold">Terjadi kesalahan input:</strong>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if (isset($user))
                @method('PUT')
            @endif

            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
                <div class="form-field">
                    <label class="label"><i class="fa-solid fa-user me-1 text-[var(--muted)]"></i> Nama Lengkap <span
                            class="text-red-500">*</span></label>
                    <input class="input" name="name" placeholder="Contoh: Operator Konten"
                        value="{{ old('name', $user->name ?? '') }}" required>
                </div>

                <div class="form-field">
                    <label class="label"><i class="fa-solid fa-envelope me-1 text-[var(--muted)]"></i> Alamat Email <span
                            class="text-red-500">*</span></label>
                    <input class="input" type="email" name="email"
                        placeholder="{{ $setting->email ?? 'operator@desamarindal2.id' }}"
                        value="{{ old('email', $user->email ?? '') }}" required>
                </div>

                <div class="form-field">
                    <label class="label"><i class="fa-solid fa-user-shield me-1 text-[var(--muted)]"></i> Hak Akses (Role)
                        <span class="text-red-500">*</span></label>
                    <select class="select" name="role" required>
                        <option value="admin" @selected(old('role', $user->role ?? 'admin') === 'admin')>Admin (Dashboard, Produk Bumdes, UMKM, Berita,
                            Profile)</option>
                        <option value="superadmin" @selected(old('role', $user->role ?? '') === 'superadmin')>Super Admin (Users, Settings, Profile)
                        </option>
                    </select>
                </div>

                <div class="form-field">
                    <label class="label"><i class="fa-solid fa-lock me-1 text-[var(--muted)]"></i> Password
                        {{ isset($user) ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
                    <input class="input" type="password" name="password" placeholder="Minimal 8 karakter"
                        {{ isset($user) ? '' : 'required' }}>
                </div>

                <div class="form-field">
                    <label class="label"><i class="fa-solid fa-shield me-1 text-[var(--muted)]"></i> Konfirmasi
                        Password</label>
                    <input class="input" type="password" name="password_confirmation" placeholder="Ulangi password">
                </div>
            </div>

            <div class="actions flex items-center gap-3 mt-7">
                <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.users.index') }}">
                    <i class="fa-solid fa-xmark"></i> Batal
                </a>
                <button class="btn flex items-center gap-2" type="submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>{{ isset($user) ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection
