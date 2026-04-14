@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Voucher WiFi')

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
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Chart Status Voucher</h3></div>
            <div class="card-body"><canvas id="statusChart" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-success">
            <div class="card-header"><h3 class="card-title">Ringkasan Cepat</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <tr><th>Sisa Ready</th><td>{{ $ready }}</td></tr>
                    <tr><th>Sudah Diberikan</th><td>{{ $sold }}</td></tr>
                    <tr><th>Terpakai</th><td>{{ $used }}</td></tr>
                    <tr><th>Kedaluwarsa</th><td>{{ $expired }}</td></tr>
                </table>
            </div>
        </div>
        <div class="card card-warning">
            <div class="card-header"><h3 class="card-title">Voucher Akan Habis ≤ 7 Hari</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Paket</th><th>Expired</th></tr></thead>
                    <tbody>
                    @forelse($expiringSoon as $item)
                        <tr>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->plan_name ?: ($item->user_group ?: '-') }}</td>
                            <td>{{ optional($item->expired_at)->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-secondary">
            <div class="card-header"><h3 class="card-title">Jumlah per Paket</h3></div>
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Total</th>
                            <th>Ready</th>
                            <th>Sold</th>
                            <th>Used</th>
                            <th>Expired</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($planSummary as $row)
                        <tr>
                            <td>{{ $row->plan_name ?: '-' }}</td>
                            <td>{{ $row->total }}</td>
                            <td>{{ $row->ready }}</td>
                            <td>{{ $row->sold }}</td>
                            <td>{{ $row->used }}</td>
                            <td>{{ $row->expired }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-danger">
            <div class="card-header"><h3 class="card-title">Pendapatan per Bulan</h3></div>
            <div class="card-body"><canvas id="revenueChart" height="140"></canvas></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header"><h3 class="card-title">Pendapatan per Paket</h3></div>
            <div class="card-body"><canvas id="planRevenueChart" height="150"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'bar',
    data: {
        labels: ['Ready', 'Sold', 'Used', 'Expired'],
        datasets: [{
            label: 'Jumlah Voucher',
            data: [{{ $ready }}, {{ $sold }}, {{ $used }}, {{ $expired }}],
            backgroundColor: ['#28a745','#17a2b8','#ffc107','#dc3545']
        }]
    }
});

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($monthlyRevenue->pluck('period')) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($monthlyRevenue->pluck('total')) !!},
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220,53,69,0.15)',
            fill: true,
            tension: 0.3
        }]
    }
});

new Chart(document.getElementById('planRevenueChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($planRevenue->pluck('label')) !!},
        datasets: [{
            data: {!! json_encode($planRevenue->pluck('total')) !!},
            backgroundColor: ['#007bff','#28a745','#ffc107','#dc3545','#6f42c1','#20c997']
        }]
    }
});
</script>
@endpush
