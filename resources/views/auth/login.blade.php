<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Voucher WiFi Manager</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        .login-page {background: linear-gradient(135deg, #1e3c72, #2a5298);} 
        .login-box {width: 400px;}
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary shadow">
        <div class="card-header text-center">
            <h3 class="mb-0"><b>Voucher WiFi</b> Manager</h3>
            <small>Login sederhana menggunakan password backend</small>
        </div>
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masukkan password admin</p>
            @if($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif
            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="password" placeholder="Password" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
