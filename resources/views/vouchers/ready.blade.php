@extends('layouts.app')

@section('title', 'Voucher Ready')
@section('page_title', 'Pilih Voucher Ready')
@section('page_subtitle', 'Ambil voucher yang masih tersedia lalu berikan ke user langsung dari halaman ini.')

@section('content')
<div class="card card-success card-outline">
    <div class="card-body">
        <form class="form-inline-grid mb-3">
            <div class="grid-col-4">
                <label class="text-sm mb-1">Filter Paket Ready</label>
                <select name="plan_key" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Paket Ready</option>
                    @foreach($plans as $key => $plan)
                        <option value="{{ $key }}" @selected($planKey === $key)>{{ $plan['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid-col-2 filter-submit-col">
                <button class="btn btn-success btn-block" type="submit"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-sm mobile-card-table">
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
                        <td data-label="No">{{ $loop->iteration + ($vouchers->currentPage() - 1) * $vouchers->perPage() }}</td>
                        <td data-label="Kode">
                            <div class="voucher-code-row">
                                <span class="voucher-code">{{ $voucher->code }}</span>
                                <button type="button" class="btn btn-xs btn-outline-primary copy-code-btn" onclick="copyVoucherCode('{{ $voucher->code }}', this)">
                                    <i class="far fa-copy mr-1"></i>Salin
                                </button>
                            </div>
                        </td>
                        <td data-label="Paket">{{ $voucher->plan_name ?: ($voucher->user_group ?: '-') }}</td>
                        <td data-label="Harga">Rp {{ number_format($voucher->price, 0, ',', '.') }}</td>
                        <td data-label="Expired">{{ optional($voucher->expired_at)->format('d M Y H:i') ?: '-' }}</td>
                        <td data-label="Berikan ke User">
                            <form action="{{ route('vouchers.sell', $voucher) }}" method="POST" class="table-action-stack">
                                @csrf
                                <input type="text" class="form-control form-control-sm" name="customer_name" placeholder="Nama user">
                                <input type="text" class="form-control form-control-sm" name="customer_phone" placeholder="No HP user">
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
