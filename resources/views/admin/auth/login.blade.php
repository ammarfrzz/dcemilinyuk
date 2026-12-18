<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — D'CemilinYuk</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Admin CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-login-body">
    <div class="login-bg-glow-1"></div>
    <div class="login-bg-glow-2"></div>

    <div class="login-card">
        <div class="login-card__aside">
            {{-- Brand Logo --}}
            <div class="login-brand">
                <img src="{{ asset('favicon.svg') }}" alt="{{ config('dcemilinyuk.brand') }} logo" width="36" height="36">
                <span>{{ config('dcemilinyuk.brand') }}</span>
            </div>

            {{-- Header Info --}}
            <div class="login-header">
                <h1 class="login-title">Admin Portal</h1>
                <p class="login-subtitle">Masuk untuk mengelola operasional dan pesanan toko secara real-time.</p>
            </div>
        </div>

        <div class="login-card__main">
            {{-- Alerts --}}
            @if ($errors->any())
                <div class="alert-box alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('info'))
                <div class="alert-box alert-info">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            {{-- Login Form --}}
            <form action="{{ route('admin.login.submit') }}" method="POST" id="adminLoginForm">
                @csrf

                <div class="login-input-group">
                    <label for="email" class="login-input-label">Alamat Email</label>
                    <div class="login-input-wrapper">
                        <i class="fa-regular fa-envelope prefix-icon"></i>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="login-input" 
                               placeholder="nama@domain.com" 
                               value="{{ old('email') }}" 
                               autocomplete="username"
                               required 
                               autofocus>
                    </div>
                </div>

                <div class="login-input-group">
                    <label for="password" class="login-input-label">Kata Sandi</label>
                    <div class="login-input-wrapper">
                        <i class="fa-solid fa-lock prefix-icon"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="login-input" 
                               placeholder="Masukkan kata sandi" 
                               autocomplete="current-password"
                               required>
                        <button type="button" class="login-toggle-pwd" id="togglePasswordBtn" aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn-submit">
                    Masuk ke Dashboard <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
                </button>
            </form>

            {{-- Akun Demo --}}
            <div class="login-demo-box">
                <div class="demo-box-label">Akun Demo</div>
                <div class="demo-box-creds">
                    <button type="button" class="demo-account" data-email="admin@dcemilinyuk.id" title="Klik untuk mengisi akun admin">
                        <code>admin@dcemilinyuk.id</code>
                        <code>password</code>
                    </button>
                    <button type="button" class="demo-account" data-email="superadmin@dcemilinyuk.id" title="Klik untuk mengisi akun super admin">
                        <code>superadmin@dcemilinyuk.id</code>
                        <code>password</code>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const pwdInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && pwdInput) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = pwdInput.type === 'password';
                pwdInput.type = isPassword ? 'text' : 'password';
                toggleIcon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            });
        }

        // Quick demo fill
        document.querySelectorAll('.demo-account').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('email').value = btn.dataset.email;
                document.getElementById('password').value = 'password';
            });
        });
    </script>
</body>
</html>
