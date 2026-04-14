@extends('layouts.app')

@section('title', 'Tentang Aplikasi')
@section('page_title', 'Tentang Web App')
@section('page_subtitle', 'Profil pengembang dan rangkuman fitur utama Ruijie Voucher Manager.')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Tentang Aplikasi</h3>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    <strong>Ruijie Voucher Manager</strong> adalah web app untuk membantu admin mengelola voucher WiFi Ruijie secara lebih cepat, tertata, dan mudah dipakai.
                    Aplikasi ini dirancang agar proses operasional harian seperti import voucher, pembagian ke pelanggan, pemantauan status, dan pengecekan pendapatan bisa dilakukan dari satu tempat.
                </p>

                <h4 class="h5 font-weight-bold mb-3">Fitur Utama</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-lg h-100 p-3">
                            <div class="d-flex align-items-start">
                                <div class="info-card-icon bg-info text-white mr-3">
                                    <i class="fas fa-file-import"></i>
                                </div>
                                <div>
                                    <h4 class="h6 font-weight-bold mb-1">Import Voucher</h4>
                                    <p class="mb-0 text-muted">Import data voucher dari file Excel atau CSV dengan proses yang lebih cepat dan aman dari duplikasi kode.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-lg h-100 p-3">
                            <div class="d-flex align-items-start">
                                <div class="info-card-icon bg-success text-white mr-3">
                                    <i class="fas fa-ticket-alt"></i>
                                </div>
                                <div>
                                    <h4 class="h6 font-weight-bold mb-1">Manajemen Voucher</h4>
                                    <p class="mb-0 text-muted">Pantau voucher berdasarkan status ready, sold, used, dan expired agar distribusi voucher lebih mudah dikontrol.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-lg h-100 p-3">
                            <div class="d-flex align-items-start">
                                <div class="info-card-icon bg-warning text-white mr-3">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div>
                                    <h4 class="h6 font-weight-bold mb-1">Siap di Mobile</h4>
                                    <p class="mb-0 text-muted">Tampilan dibuat responsif supaya admin tetap nyaman memakai aplikasi ini dari smartphone maupun desktop.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded-lg h-100 p-3">
                            <div class="d-flex align-items-start">
                                <div class="info-card-icon bg-danger text-white mr-3">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div>
                                    <h4 class="h6 font-weight-bold mb-1">Dashboard Pendapatan</h4>
                                    <p class="mb-0 text-muted">Lihat pendapatan dengan filter mingguan atau bulanan tanpa mengubah ringkasan global voucher lainnya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Pengembang</h3>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Eddy Adha Saputra</strong></p>
                <p class="text-muted mb-3">
                    Pengembang web app ini dengan fokus pada aplikasi internal, antarmuka yang ringan, dan alur kerja operasional yang praktis.
                </p>
                <div class="d-flex flex-column" style="gap:.5rem;">
                    <a href="https://www.linkedin.com/in/eddyyucca/" target="_blank" rel="noopener" class="btn btn-outline-primary btn-block">
                        <i class="fab fa-linkedin mr-1"></i> LinkedIn
                    </a>
                    <a href="https://github.com/eddyyucca" target="_blank" rel="noopener" class="btn btn-outline-dark btn-block">
                        <i class="fab fa-github mr-1"></i> GitHub
                    </a>
                    <a href="https://www.instagram.com/eddy_adha_s" target="_blank" rel="noopener" class="btn btn-outline-danger btn-block">
                        <i class="fab fa-instagram mr-1"></i> Instagram
                    </a>
                </div>
            </div>
        </div>

        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Website Utama</h3>
            </div>
            <div class="card-body">
                <p class="mb-2 text-muted">Informasi utama dan profil bisnis tersedia di website resmi berikut.</p>
                <a href="https://fluxaborneo.tech" target="_blank" rel="noopener" class="btn btn-info btn-block">
                    <i class="fas fa-globe mr-1"></i> fluxaborneo.tech
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
