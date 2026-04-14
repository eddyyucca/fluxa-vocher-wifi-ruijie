@extends('layouts.app')

@section('title', 'Import Voucher')
@section('page_title', 'Import Voucher Ruijie')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Upload File Voucher</h3></div>
            <form action="{{ route('vouchers.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>File Voucher</label>
                        <input type="file" name="voucher_file" class="form-control" accept=".xlsx,.csv,.txt" required>
                        <small class="text-muted">Bisa langsung upload file export Ruijie seperti Excel yang Anda kirim.</small>
                    </div>

                    <div class="alert alert-info mb-0">
                        <strong>Auto mapping aktif.</strong><br>
                        Sistem akan membaca kolom bawaan seperti:<br>
                        <code>Voucher code</code>, <code>User group</code>, <code>Status</code>, <code>Price</code>, <code>Period</code>, <code>Created at</code>, <code>Activated at</code>, <code>Expired at</code>.<br><br>
                        Jika <strong>kode voucher sama</strong>, data akan <strong>di-skip otomatis</strong> dan tidak diimport ulang.
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary"><i class="fas fa-upload"></i> Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Paket yang Didukung</h3></div>
            <div class="card-body">
                <ul class="mb-0 pl-3">
                    <li>3 hari = Rp 15.000</li>
                    <li>7 hari = Rp 30.000</li>
                    <li>30 hari = Rp 100.000</li>
                </ul>
                <hr>
                <p class="mb-0 text-sm text-muted">Harga dan durasi akan dibaca otomatis dari data Ruijie. Jika user group tidak dikenal, data tetap masuk dan ditandai sebagai paket lainnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection
