@extends('layouts.app')

@section('title', 'Semua Voucher')
@section('page_title', 'Semua Voucher')
@section('page_subtitle', 'Filter voucher berdasarkan status, paket, dan pencarian kode atau user.')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-body">
        <form class="form-inline-grid mb-3">
            <div class="grid-col-4">
                <label class="text-sm mb-1">Cari Voucher</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Kode / user / no hp / group">
            </div>
            <div class="grid-col-3">
                <label class="text-sm mb-1">Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach(['ready' => 'Ready', 'sold' => 'Sold', 'used' => 'Used', 'expired' => 'Expired'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid-col-3">
                <label class="text-sm mb-1">Paket</label>
                <select name="plan_key" class="form-control">
                    <option value="">Semua Paket</option>
                    @foreach($plans as $key => $plan)
                        <option value="{{ $key }}" @selected(request('plan_key') === $key)>{{ $plan['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid-col-2 filter-submit-col">
                <button class="btn btn-primary btn-block"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-sm mobile-card-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Paket</th>
                        <th>Status</th>
                        <th>Harga</th>
                        <th>Expired</th>
                        <th>User</th>
                        <th>Source</th>
                        <th width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($vouchers as $voucher)
                    <tr>
                        <td data-label="No">{{ $loop->iteration + ($vouchers->currentPage() - 1) * $vouchers->perPage() }}</td>
                        <td data-label="Kode">
                            <div class="voucher-code-row">
                                <span class="voucher-code">{{ $voucher->code }}</span>
                                <button type="button" class="btn btn-xs btn-outline-primary copy-code-btn" onclick="copyVoucherCode('{{ $voucher->code }}', this)">
                                    <i class="far fa-copy mr-1"></i>Salin
                                </button>
                            </div>
                        </td>
                        <td data-label="Paket">
                            <div>{{ $voucher->plan_name ?: '-' }}</div>
                            <small class="text-muted">{{ $voucher->user_group ?: $voucher->period_label ?: '-' }}</small>
                        </td>
                        <td data-label="Status">
                            @php
                                $badge = match($voucher->status) {
                                    'ready' => 'success',
                                    'sold' => 'primary',
                                    'used' => 'warning',
                                    'expired' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge badge-{{ $badge }}">{{ $voucher->display_status }}</span>
                        </td>
                        <td data-label="Harga">Rp {{ number_format($voucher->price, 0, ',', '.') }}</td>
                        <td data-label="Expired">{{ optional($voucher->expired_at)->format('d M Y H:i') ?: '-' }}</td>
                        <td data-label="User">
                            {{ $voucher->customer_name ?: '-' }}<br>
                            <small class="text-muted">{{ $voucher->customer_phone ?: '' }}</small>
                        </td>
                        <td data-label="Source">
                            <small>Status Ruijie: {{ $voucher->source_status ?: '-' }}</small><br>
                            <small>Devices: {{ $voucher->devices ?: '-' }}</small>
                        </td>
                        <td data-label="Aksi">
                            <div class="table-action-stack">
                                @if($voucher->status === 'ready')
                                <form action="{{ route('vouchers.sell', $voucher) }}" method="POST" class="mb-0">
                                    @csrf
                                    <input type="text" name="customer_name" class="form-control form-control-sm mb-1" placeholder="Nama user">
                                    <input type="text" name="customer_phone" class="form-control form-control-sm mb-1" placeholder="No HP">
                                    <button class="btn btn-sm btn-primary btn-block">Berikan ke User</button>
                                </form>
                                @endif

                                <div class="d-flex flex-wrap" style="gap:.35rem;">
                                    @if(in_array($voucher->status, ['ready','sold']))
                                    <form action="{{ route('vouchers.markUsed', $voucher) }}" method="POST" class="mb-0 flex-fill">
                                        @csrf
                                        <button class="btn btn-sm btn-warning btn-block">Tandai Used</button>
                                    </form>
                                    @endif

                                    @if($voucher->status !== 'ready')
                                    <form action="{{ route('vouchers.markReady', $voucher) }}" method="POST" class="mb-0 flex-fill">
                                        @csrf
                                        <button class="btn btn-sm btn-secondary btn-block">Kembalikan Ready</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Belum ada data voucher.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $vouchers->firstItem() ?? 0 }} - {{ $vouchers->lastItem() ?? 0 }} dari {{ $vouchers->total() }} voucher
                </small>
            </div>
            <div>
                {{ $vouchers->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
