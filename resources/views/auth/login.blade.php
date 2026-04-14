<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>Login - Voucher WiFi Manager</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        body.login-page{
            min-height:100vh;
            margin:0;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,.22), transparent 30%),
                radial-gradient(circle at bottom right, rgba(255,255,255,.12), transparent 24%),
                linear-gradient(135deg,#0f172a 0%,#1d4ed8 55%,#38bdf8 100%);
            display:flex;
            align-items:center;
            justify-content:center;
            padding:1.25rem;
            font-family:'Source Sans Pro',sans-serif;
        }
        .login-shell{width:100%;max-width:440px;overflow:hidden;border-radius:1.5rem;box-shadow:0 24px 60px rgba(15,23,42,.28);background:#fff}
        .login-panel{padding:2rem;background:#fff}
        .login-card{width:100%}
        .login-brand{display:flex;align-items:center;justify-content:center;gap:.6rem;font-weight:700;color:#1e3a8a;margin-bottom:1.4rem}
        .login-brand i{width:42px;height:42px;border-radius:999px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#dbeafe,#bfdbfe)}
        .login-heading h1{font-size:1.7rem;font-weight:700;color:#111827;margin-bottom:.35rem}
        .login-card .alert{border-radius:.85rem}
        .password-wrap{position:relative}
        .password-toggle{position:absolute;right:.75rem;top:50%;transform:translateY(-50%);border:0;background:transparent;color:#6b7280;z-index:5}
        .form-control{height:48px;border-radius:.85rem;padding-right:2.75rem}
        .input-label{font-weight:600;font-size:.92rem;margin-bottom:.45rem;color:#374151}
        .btn-login{height:48px;border-radius:.9rem;font-weight:700;font-size:1rem;box-shadow:0 10px 25px rgba(29,78,216,.2)}
        .login-footer{margin-top:1.25rem;padding-top:1rem;border-top:1px solid #e5e7eb;font-size:.88rem;color:#6b7280;text-align:center}
        .login-footer-links{display:flex;flex-wrap:wrap;justify-content:center;gap:.45rem .85rem;margin-top:.45rem}
        .login-footer a{color:#1d4ed8;font-weight:600}
        @media (max-width: 575.98px){
            body.login-page{padding:.85rem}
            .login-shell{border-radius:1.1rem}
            .login-panel{padding:1.25rem}
            .login-heading h1{font-size:1.45rem}
        }
    </style>
</head>
<body class="hold-transition login-page">
    <div class="login-shell">
        <div class="login-panel">
            <div class="login-card">
                <div class="login-brand">
                    <i class="fas fa-wifi"></i>
                    <span>Ruijie Voucher Manager</span>
                </div>
                <div class="login-heading">
                    <h1>Login</h1>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="input-label" for="password">Password Admin</label>
                        <div class="password-wrap">
                            <input id="password" type="password" class="form-control" name="password" placeholder="Masukkan password" required autofocus>
                            <button type="button" class="password-toggle" aria-label="Tampilkan password" onclick="togglePassword()">
                                <i id="toggleIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-login">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </button>
                </form>

                <div class="login-footer">
                    <div><strong>Ruijie Voucher Manager</strong> by <a href="https://www.linkedin.com/in/eddyyucca/" target="_blank" rel="noopener">Eddy Adha Saputra</a></div>
                    <div class="login-footer-links">
                        <a href="https://fluxaborneo.tech" target="_blank" rel="noopener">fluxaborneo.tech</a>
                        <a href="https://github.com/eddyyucca" target="_blank" rel="noopener">GitHub</a>
                        <a href="https://www.instagram.com/eddy_adha_s" target="_blank" rel="noopener">Instagram</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
        }
    </script>
</body>
</html>
