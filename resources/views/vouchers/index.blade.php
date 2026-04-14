@extends('layouts.app')

@section('title', 'Semua Voucher')
@section('page_title', 'Semua Voucher')

@section('content')
<div class="card card-outline card-primary">
    <div class="card-body">
        <form class="row mb-3">
            <div class="col-md-3 mb-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kode / user / no hp / group">
            </div>
            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach(['ready' => 'Ready', 'sold' => 'Sold', 'used' => 'Used', 'expired' => 'Expired'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <select name="plan_key" class="form-control">
                    <option value="">Semua Paket</option>
                    @foreach($plans as $key => $plan)
                        <option value="{{ $key }}" @selected(request('plan_key') === $key)>{{ $plan['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <button class="btn btn-primary btn-block">Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-sm">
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
                        <td>{{ $loop->iteration + ($vouchers->currentPage() - 1) * $vouchers->perPage() }}</td>
                        <td class="voucher-code">{{ $voucher->code }}</td>
                        <td>
                            <div>{{ $voucher->plan_name ?: '-' }}</div>
                            <small class="text-muted">{{ $voucher->user_group ?: $voucher->period_label ?: '-' }}</small>
                        </td>
                        <td>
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
                        <td>Rp {{ number_format($voucher->price, 0, ',', '.') }}</td>
                        <td>{{ optional($voucher->expired_at)->format('d M Y H:i') ?: '-' }}</td>
                        <td>
                            {{ $voucher->customer_name ?: '-' }}<br>
                            <small class="text-muted">{{ $voucher->customer_phone ?: '' }}</small>
                        </td>
                        <td>
                            <small>Status Ruijie: {{ $voucher->source_status ?: '-' }}</small><br>
                            <small>Devices: {{ $voucher->devices ?: '-' }}</small>
                        </td>
                        <td>
                            @if($voucher->status === 'ready')
                            <form action="{{ route('vouchers.sell', $voucher) }}" method="POST" class="mb-2">
                                @csrf
                                <input type="text" name="customer_name" class="form-control form-control-sm mb-1" placeholder="Nama user">
                                <input type="text" name="customer_phone" class="form-control form-control-sm mb-1" placeholder="No HP">
                                <button class="btn btn-sm btn-primary btn-block">Berikan ke User</button>
                            </form>
                            @endif

                            @if(in_array($voucher->status, ['ready','sold']))
                            <form action="{{ route('vouchers.markUsed', $voucher) }}" method="POST" class="d-inline-block mb-1">
                                @csrf
                                <button class="btn btn-sm btn-warning">Tandai Used</button>
                            </form>
                            @endif

                            @if($voucher->status !== 'ready')
                            <form action="{{ route('vouchers.markReady', $voucher) }}" method="POST" class="d-inline-block">
                                @csrf
                                <button class="btn btn-sm btn-secondary">Kembalikan Ready</button>
                            </form>
                            @endif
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
