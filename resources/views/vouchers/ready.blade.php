@extends('layouts.app')

@section('title', 'Voucher Ready')
@section('page_title', 'Pilih Voucher Ready')

@section('content')
<div class="card card-success card-outline">
    <div class="card-body">
        <form class="row mb-3">
            <div class="col-md-4">
                <select name="plan_key" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Paket Ready</option>
                    @foreach($plans as $key => $plan)
                        <option value="{{ $key }}" @selected($planKey === $key)>{{ $plan['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-sm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Paket</th>
                        <th>Harga</th>
                        <th>Expired</th>
                        <th width="260">Berikan ke User</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($vouchers as $voucher)
                    <tr>
                        <td>{{ $loop->iteration + ($vouchers->currentPage() - 1) * $vouchers->perPage() }}</td>
                        <td class="voucher-code">{{ $voucher->code }}</td>
                        <td>{{ $voucher->plan_name ?: ($voucher->user_group ?: '-') }}</td>
                        <td>Rp {{ number_format($voucher->price, 0, ',', '.') }}</td>
                        <td>{{ optional($voucher->expired_at)->format('d M Y H:i') ?: '-' }}</td>
                        <td>
                            <form action="{{ route('vouchers.sell', $voucher) }}" method="POST">
                                @csrf
                                <div class="input-group input-group-sm mb-1">
                                    <input type="text" class="form-control" name="customer_name" placeholder="Nama user">
                                </div>
                                <div class="input-group input-group-sm mb-1">
                                    <input type="text" class="form-control" name="customer_phone" placeholder="No HP user">
                                </div>
                                <button class="btn btn-primary btn-sm btn-block">Pilih & Berikan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada voucher ready.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $vouchers->firstItem() ?? 0 }} - {{ $vouchers->lastItem() ?? 0 }} dari {{ $vouchers->total() }} voucher ready
                </small>
            </div>
            <div>
                {{ $vouchers->links('vendor.pagination.bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
