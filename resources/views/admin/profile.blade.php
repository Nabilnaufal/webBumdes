@extends('layouts.admin')

@section('title', 'Pengaturan Profil — Admin')
@section('active', 'profile')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.users.index') : route('admin.dashboard') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        <i class="fa-solid fa-arrow-left"></i> {{ auth()->user()->isSuperAdmin() ? 'Kembali ke Users' : 'Kembali ke Dashboard' }}
    </a>
    <strong><i class="fa-solid fa-user-gear me-1"></i> Profil Saya</strong>
</header>
@endsection

@section('content')
<div class="w-full">
    <div class="section-header mb-6">
        <div class="kicker">Akun Saya</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Pengaturan Profil</h1>
        <p class="mt-1 text-sm" style="color:var(--muted)">Kelola informasi identitas akun dan ubah kata sandi Anda.</p>
    </div>



    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Information Card -->
            <div class="card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
                <h2 class="text-base font-extrabold mb-4 pb-3 border-b flex items-center gap-2" style="border-color:var(--line);color:var(--ink)">
                    <i class="fa-solid fa-id-card text-[var(--primary)]"></i> Informasi Identitas
                </h2>

                <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
                    <div class="form-field min-[641px]:col-span-2">
                        <label class="label"><i class="fa-solid fa-user me-1 text-[var(--muted)]"></i> Nama Lengkap <span class="text-red-500">*</span></label>
                        <input class="input" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-field">
                        <label class="label"><i class="fa-solid fa-envelope me-1 text-[var(--muted)]"></i> Alamat Email <span class="text-red-500">*</span></label>
                        <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-field">
                        <label class="label"><i class="fa-solid fa-user-shield me-1 text-[var(--muted)]"></i> Peran Akun (Role)</label>
                        <input class="input bg-slate-100 font-bold" value="{{ $user->isSuperAdmin() ? 'Super Admin' : 'Admin' }}" readonly disabled>
                    </div>
                </div>
            </div>

            <!-- Password Card -->
            <div class="card p-6 rounded-2xl bg-white border" style="border-color:var(--line)">
                <h2 class="text-base font-extrabold mb-1 flex items-center gap-2" style="color:var(--ink)">
                    <i class="fa-solid fa-key text-[var(--primary)]"></i> Ubah Password Baru
                </h2>
                <p class="text-xs mb-4 text-[var(--muted)]">Kosongkan kolom password di bawah ini jika Anda tidak ingin mengubah kata sandi.</p>

                <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
                    <div class="form-field min-[641px]:col-span-2">
                        <label class="label"><i class="fa-solid fa-lock me-1 text-[var(--muted)]"></i> Password Saat Ini</label>
                        <input class="input" type="password" name="current_password" placeholder="Masukkan password saat ini jika mau ubah password">
                    </div>

                    <div class="form-field">
                        <label class="label"><i class="fa-solid fa-key me-1 text-[var(--muted)]"></i> Password Baru</label>
                        <input class="input" type="password" name="password" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="form-field">
                        <label class="label"><i class="fa-solid fa-shield me-1 text-[var(--muted)]"></i> Konfirmasi Password Baru</label>
                        <input class="input" type="password" name="password_confirmation" placeholder="Ketik ulang password baru">
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="flex items-center gap-3">
                <button class="btn flex items-center gap-2" type="submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
