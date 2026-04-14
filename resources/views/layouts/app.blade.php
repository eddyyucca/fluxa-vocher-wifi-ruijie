<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Ruijie Voucher Manager')</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        body{font-size:.95rem}
        .layout-fixed .main-sidebar{box-shadow:0 0 20px rgba(0,0,0,.08)}
        .brand-link{display:flex;align-items:center;min-height:57px;font-weight:700}
        .brand-link .brand-text{white-space:normal;line-height:1.15}
        .main-header{border-bottom:1px solid rgba(0,0,0,.06)}
        .main-header .navbar-nav .nav-link{height:auto}
        .main-header .navbar-nav.ml-auto{padding-right:.75rem}
        .page-subtitle{font-size:.92rem;color:#6c757d;margin-top:.15rem}
        .small-box{border-radius:1rem;overflow:hidden;box-shadow:0 8px 22px rgba(0,0,0,.08)}
        .small-box .inner{padding:1.15rem}
        .small-box .inner h3{font-size:1.8rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .small-box .inner p{margin:0;font-size:.95rem}
        .small-box .icon>i{font-size:52px;top:18px}
        .card{border-radius:1rem;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,.06);border:0}
        .card-header{border-bottom:1px solid rgba(0,0,0,.05)}
        .card-tools .badge{font-size:12px}
        .voucher-code{font-weight:700;letter-spacing:.8px;word-break:break-word}
        .table{margin-bottom:0}
        .table td,.table th{vertical-align:middle}
        .table-responsive{border-radius:.75rem}
        .table-action-stack{display:flex;flex-direction:column;gap:.5rem;min-width:220px}
        .voucher-code-row{display:flex;align-items:center;gap:.5rem;justify-content:space-between}
        .copy-code-btn{white-space:nowrap}
        .form-inline-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:.75rem;align-items:end}
        .form-inline-grid .grid-col-2{grid-column:span 2}
        .form-inline-grid .grid-col-3{grid-column:span 3}
        .form-inline-grid .grid-col-4{grid-column:span 4}
        .form-inline-grid .grid-col-6{grid-column:span 6}
        .form-inline-grid .grid-col-12{grid-column:span 12}
        .form-inline-grid .form-control,
        .form-inline-grid .custom-select,
        .form-inline-grid .btn{width:100%}
        .filter-submit-col .btn{min-height:calc(1.5em + .75rem + 2px)}
        .pagination-wrap{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
        .pagination{margin:0;flex-wrap:wrap}
        .pagination .page-link{border-radius:.35rem;margin:0 2px;color:#007bff}
        .pagination .page-item.active .page-link{background-color:#007bff;border-color:#007bff;color:#fff}
        .pagination .page-item.disabled .page-link{color:#6c757d}
        .content-header{padding-bottom:.35rem}
        .content-header h1{font-size:1.6rem;font-weight:700;margin-bottom:0}
        .alert{border-radius:.75rem}
        .stat-table th{width:48%}
        .chart-card canvas{width:100% !important}
        .footer-links{display:inline-flex;flex-wrap:wrap;gap:.5rem .85rem;align-items:center}
        .info-card-icon{width:52px;height:52px;border-radius:1rem;display:inline-flex;align-items:center;justify-content:center;font-size:1.15rem}

        @media (max-width: 991.98px){
            .content-header h1{font-size:1.4rem}
            .small-box .inner h3{font-size:1.55rem}
            .form-inline-grid .grid-col-3,
            .form-inline-grid .grid-col-2,
            .form-inline-grid .grid-col-4,
            .form-inline-grid .grid-col-6{grid-column:span 6}
            .main-header .navbar-nav.ml-auto{flex-direction:row;align-items:center}
        }

        @media (max-width: 767.98px){
            body:not(.sidebar-collapse) .main-sidebar,
            body:not(.sidebar-collapse) .main-sidebar::before{box-shadow:0 0 0 9999px rgba(0,0,0,.28)}
            .content-wrapper>.content{padding-top:.15rem}
            .small-box{margin-bottom:1rem}
            .small-box .icon{display:none}
            .small-box .inner h3{font-size:1.35rem;white-space:normal}
            .table td,.table th{white-space:nowrap}
            .table-mobile-stack td{white-space:normal}
            .table-action-stack{min-width:180px}
            .pagination-wrap{flex-direction:column;align-items:flex-start}
            .main-header .navbar-nav.ml-auto{margin-left:auto !important;gap:.25rem}
            .header-status-text{display:none}
            .form-inline-grid .grid-col-3,
            .form-inline-grid .grid-col-2,
            .form-inline-grid .grid-col-4,
            .form-inline-grid .grid-col-6,
            .form-inline-grid .grid-col-12{grid-column:span 12}
            .card-body{padding:1rem}
            .content-header .row{margin-bottom:0}
            .mobile-card-table thead{display:none}
            .mobile-card-table,.mobile-card-table tbody,.mobile-card-table tr,.mobile-card-table td{display:block;width:100%}
            .mobile-card-table tr{border:1px solid rgba(0,0,0,.08);border-radius:.9rem;margin-bottom:.85rem;padding:.85rem;background:#fff}
            .mobile-card-table td{border:0 !important;padding:.4rem 0 !important;white-space:normal !important}
            .mobile-card-table td::before{content:attr(data-label);display:block;font-size:.75rem;font-weight:700;text-transform:uppercase;color:#6c757d;margin-bottom:.15rem;letter-spacing:.04em}
            .mobile-card-table td[data-label="Aksi"]::before,
            .mobile-card-table td[data-label="Berikan ke User"]::before{margin-bottom:.45rem}
            .mobile-card-table td:first-child{padding-top:0 !important}
            .mobile-card-table td:last-child{padding-bottom:0 !important}
            .voucher-code-row{align-items:flex-start;flex-direction:column}
            .copy-code-btn{width:100%}
            .filter-submit-col .btn{min-height:44px}
        }

        @media (max-width: 575.98px){
            .content-header{padding-top:.8rem}
            .content-header h1{font-size:1.2rem}
            .brand-link{padding-top:.85rem;padding-bottom:.85rem}
            .main-footer{font-size:.8rem}
            .btn,.form-control,.custom-select{font-size:.92rem}
            .pagination .page-link{padding:.35rem .6rem}
            .main-header .navbar-nav.ml-auto{padding-right:.5rem}
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item mr-2 header-status-text text-sm text-muted">Password backend aktif</li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> <span class="d-none d-sm-inline">Logout</span></button>
                </form>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text ml-2">Voucher WiFi Manager</span>
        </a>

        <div class="sidebar">
            <nav class="mt-3 pb-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vouchers.import.form') }}" class="nav-link {{ request()->routeIs('vouchers.import.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-import"></i>
                            <p>Import Voucher</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vouchers.ready') }}" class="nav-link {{ request()->routeIs('vouchers.ready') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ticket-alt"></i>
                            <p>Voucher Ready</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vouchers.index') }}" class="nav-link {{ request()->routeIs('vouchers.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-list"></i>
                            <p>Semua Voucher</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-info-circle"></i>
                            <p>Tentang</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2 align-items-center">
                    <div class="col-sm-8">
                        <h1>@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <div class="page-subtitle">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger mb-0">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer text-sm">
        <strong>Ruijie Voucher Manager</strong> by
        <a href="https://www.linkedin.com/in/eddyyucca/" target="_blank" rel="noopener">Eddy Adha Saputra</a>.
        <span class="footer-links ml-2">
            <a href="https://fluxaborneo.tech" target="_blank" rel="noopener">fluxaborneo.tech</a>
            <a href="https://github.com/eddyyucca" target="_blank" rel="noopener" class="mr-2">GitHub</a>
            <a href="https://www.instagram.com/eddy_adha_s" target="_blank" rel="noopener">Instagram</a>
        </span>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    async function copyVoucherCode(code, button) {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(code);
            } else {
                const input = document.createElement('textarea');
                input.value = code;
                input.style.position = 'fixed';
                input.style.opacity = '0';
                document.body.appendChild(input);
                input.focus();
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
            }

            const original = button.dataset.originalLabel || button.innerHTML;
            button.dataset.originalLabel = original;
            button.innerHTML = '<i class="fas fa-check mr-1"></i>Tersalin';
            button.classList.remove('btn-outline-primary');
            button.classList.add('btn-success');

            setTimeout(() => {
                button.innerHTML = original;
                button.classList.remove('btn-success');
                button.classList.add('btn-outline-primary');
            }, 1800);
        } catch (error) {
            alert('Kode voucher gagal disalin.');
        }
    }
</script>
@stack('scripts')
</body>
</html>
