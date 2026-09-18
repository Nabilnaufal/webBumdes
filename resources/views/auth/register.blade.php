<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Baru - Bumdes Desa Marindal {{ $setting->nama_desa ?? '' }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-box {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: var(--radius, 20px);
            box-shadow: var(--shadow, 0 18px 45px rgba(24, 56, 34, 0.15));
            border: 1px solid var(--line, rgba(35, 107, 56, 0.22));
            padding: 36px 32px;
        }

        .auth-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 24px;
        }

        .auth-brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--primary, #236b38);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 12px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .auth-brand h1 {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--ink, #1f2d1f);
            margin: 0;
            line-height: 1.2;
        }

        .auth-brand p {
            font-size: 0.88rem;
            color: var(--muted, #66735f);
            margin: 4px 0 0 0;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.08);
            border: 1px solid rgba(220, 38, 38, 0.25);
            color: #dc2626;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .auth-field {
            margin-bottom: 16px;
        }

        .auth-field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--ink, #1f2d1f);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted, #66735f);
            font-size: 0.95rem;
        }

        .auth-input {
            width: 100%;
            padding: 12px 42px 12px 40px;
            border: 1px solid var(--line, rgba(35, 107, 56, 0.22));
            border-radius: 12px;
            font-size: 0.95rem;
            color: var(--ink, #1f2d1f);
            background: #fff;
            transition: all 0.2s ease;
        }

        .auth-input:focus {
            outline: none;
            border-color: var(--primary, #236b38);
            box-shadow: 0 0 0 3px rgba(35, 107, 56, 0.15);
        }

        .password-toggle-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--muted, #66735f);
            cursor: pointer;
            font-size: 0.95rem;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .password-toggle-btn:hover {
            color: var(--primary, #236b38);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: var(--primary, #236b38);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 8px 20px rgba(35, 107, 56, 0.25);
            margin-top: 20px;
        }

        .btn-submit:hover {
            background: #1b542c;
            transform: translateY(-1px);
        }

        .login-link-box {
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--muted, #66735f);
        }

        .login-link-box a {
            color: var(--primary, #236b38);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link-box a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--muted, #66735f);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: var(--primary, #236b38);
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <div class="auth-brand">
                <div class="auth-brand-mark">DS</div>
                <h1>Daftar Akun Baru</h1>
                <p>Bumdes Desa Marindal {{ $setting->nama_desa ?? '' }}</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <strong class="block mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Pendaftaran Gagal:</strong>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="auth-field">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-group">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input id="name" class="auth-input" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama Anda">
                    </div>
                </div>

                <!-- Email -->
                <div class="auth-field">
                    <label for="email">Alamat Email</label>
                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required placeholder="email@desasukamaju.id">
                    </div>
                </div>

                <!-- Password -->
                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input id="password" class="auth-input" type="password" name="password" required placeholder="Minimal 8 karakter">
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password', 'pass-icon')" aria-label="Tampilkan Password">
                            <i id="pass-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="auth-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-group">
                        <i class="fa-solid fa-check-double input-icon"></i>
                        <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required placeholder="Ulangi password">
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', 'confirm-icon')" aria-label="Tampilkan Konfirmasi Password">
                            <i id="confirm-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button class="btn-submit" type="submit">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <div class="login-link-box">
                Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>

            <a class="back-link" href="{{ route('home') }}">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Halaman Utama</span>
            </a>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
