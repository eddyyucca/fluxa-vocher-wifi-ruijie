@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Voucher WiFi')
@section('page_subtitle', 'Ringkasan stok voucher dan pemantauan penjualan dengan filter periode mingguan atau bulanan.')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $total }}</h3><p>Total Voucher</p></div>
            <div class="icon"><i class="fas fa-ticket-alt"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $ready }}</h3><p>Voucher Ready</p></div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $used }}</h3><p>Voucher Terpakai</p></div>
            <div class="icon"><i class="fas fa-wifi"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>Rp {{ number_format($revenue, 0, ',', '.') }}</h3><p>Total Pendapatan</p></div>
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card card-primary chart-card">
            <div class="card-header"><h3 class="card-title">Chart Status Voucher</h3></div>
            <div class="card-body"><canvas id="statusChart" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-success">
            <div class="card-header"><h3 class="card-title">Ringkasan Cepat</h3></div>
            <div class="card-body p-0">
                <div class="table-responsive table-mobile-stack">
                    <table class="table table-sm mb-0 stat-table">
                        <tr><th>Sisa Ready</th><td>{{ $ready }}</td></tr>
                        <tr><th>Sudah Diberikan</th><td>{{ $sold }}</td></tr>
                        <tr><th>Terpakai</th><td>{{ $used }}</td></tr>
                        <tr><th>Kedaluwarsa</th><td>{{ $expired }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">Voucher Akan Habis <= 7 Hari</h3></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Kode</th><th>Paket</th><th>Expired</th></tr></thead>
                        <tbody>
                            @forelse($expiringSoon as $row)
                                <tr>
                                    <td class="voucher-code">{{ $row->code }}</td>
                                    <td>{{ $row->plan_name ?: ($row->user_group ?: '-') }}</td>
                                    <td>{{ optional($row->expired_at)->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada voucher mendekati habis.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">Filter Pendapatan</h3>
            </div>
            <div class="card-body">
                <form class="form-inline-grid">
                    <div class="grid-col-3">
                        <label class="text-sm mb-1">Jenis Periode</label>
                        <select name="period_type" id="periodType" class="form-control">
                            <option value="month" @selected($periodType === 'month')>Bulanan</option>
                            <option value="week" @selected($periodType === 'week')>Mingguan</option>
                        </select>
                    </div>
                    <div class="grid-col-3" id="monthField">
                        <label class="text-sm mb-1">Pilih Bulan</label>
                        <input type="month" name="month" value="{{ $selectedMonth }}" class="form-control">
                    </div>
                    <div class="grid-col-3" id="weekField">
                        <label class="text-sm mb-1">Pilih Minggu</label>
                        <input type="week" name="week" value="{{ $selectedWeek }}" class="form-control">
                    </div>
                    <div class="grid-col-3 filter-submit-col">
                        <button class="btn btn-danger btn-block"><i class="fas fa-search mr-1"></i> Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card chart-card">
            <div class="card-header"><h3 class="card-title">Pendapatan {{ $periodLabel }}</h3></div>
            <div class="card-body"><canvas id="revenueChart" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card chart-card">
            <div class="card-header"><h3 class="card-title">Ringkasan {{ $periodLabel }}</h3></div>
            <div class="card-body p-0">
                <div class="table-responsive table-mobile-stack">
                    <table class="table table-sm mb-0 stat-table">
                        <tr><th>Periode</th><td>{{ $periodLabel }}</td></tr>
                        <tr><th>Voucher Diberikan</th><td>{{ $periodSold }}</td></tr>
                        <tr><th>Voucher Dipakai</th><td>{{ $periodUsed }}</td></tr>
                        <tr><th>Pendapatan</th><td>Rp {{ number_format($periodRevenue, 0, ',', '.') }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card chart-card">
            <div class="card-header"><h3 class="card-title">Pendapatan per Paket pada {{ $periodLabel }}</h3></div>
            <div class="card-body"><canvas id="planRevenueChart" height="120"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const periodTypeSelect = document.getElementById('periodType');
const monthField = document.getElementById('monthField');
const weekField = document.getElementById('weekField');

function syncPeriodFields() {
    const isWeek = periodTypeSelect.value === 'week';
    weekField.style.display = isWeek ? 'block' : 'none';
    monthField.style.display = isWeek ? 'none' : 'block';
}

syncPeriodFields();
periodTypeSelect.addEventListener('change', syncPeriodFields);

new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: ['Ready', 'Sold', 'Used', 'Expired'],
        datasets: [{
            label: 'Jumlah Voucher',
            data: [{{ $statusChart['ready'] }}, {{ $statusChart['sold'] }}, {{ $statusChart['used'] }}, {{ $statusChart['expired'] }}],
            backgroundColor: ['#28a745', '#007bff', '#ffc107', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
document.getElementById('statusChart').parentElement.style.height = '320px';

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($periodRevenueChart->pluck('period')->map(fn ($period) => \Carbon\Carbon::parse($period)->format('d M'))) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($periodRevenueChart->pluck('total')) !!},
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220,53,69,0.15)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
document.getElementById('revenueChart').parentElement.style.height = '320px';

new Chart(document.getElementById('planRevenueChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($planRevenue->pluck('label')) !!},
        datasets: [{
            data: {!! json_encode($planRevenue->pluck('total')) !!},
            backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#20c997']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});
document.getElementById('planRevenueChart').parentElement.style.height = '320px';
</script>
@endpush
