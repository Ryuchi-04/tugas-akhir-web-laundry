@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')
@section('page_title', 'Dashboard')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Halo, {{ $customer->name }}</h1>
            <p class="text-muted mb-0">Ringkasan pesanan dan informasi akun Anda.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-washify">
                <i class="bi bi-bag me-1"></i> Pesanan Saya
            </a>
            <a href="{{ route('services') }}" class="btn btn-washify">
                <i class="bi bi-basket me-1"></i> Lihat Daftar Layanan
            </a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <div class="card card-washify p-3 h-100">
                <div class="small text-muted">Total pesanan</div>
                <div class="h4 mb-0">{{ number_format($totalOrders, 0, ',', '.') }}</div>
            </div>
        </div>
        @foreach ($orderCounts as $status => $count)
            <div class="col">
                <div class="card card-washify p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="small text-muted">{{ \App\Models\Order::ORDER_STATUSES[$status] ?? $status }}</div>
                        <span class="badge text-bg-{{ \App\Models\Order::ORDER_STATUS_BADGES[$status] ?? 'secondary' }}">
                            {{ number_format($count, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <section class="card card-washify p-3 p-lg-4 mb-4" aria-labelledby="customer-summary-title">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0" id="customer-summary-title">Informasi pelanggan</h2>
            <a href="{{ route('customer.profile') }}" class="btn btn-sm btn-outline-washify">
                <i class="bi bi-person me-1"></i> Lihat profil
            </a>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3 text-muted fw-normal">Nama</dt>
            <dd class="col-sm-9">{{ $customer->name }}</dd>
            <dt class="col-sm-3 text-muted fw-normal">Email</dt>
            <dd class="col-sm-9">{{ $customer->email }}</dd>
            <dt class="col-sm-3 text-muted fw-normal">Nomor telepon</dt>
            <dd class="col-sm-9">{{ $customer->phone ?: 'Belum diisi' }}</dd>
            <dt class="col-sm-3 text-muted fw-normal">Alamat</dt>
            <dd class="col-sm-9">{{ $customer->address ?: 'Belum diisi' }}</dd>
        </dl>
    </section>

    <section class="card card-washify overflow-hidden" aria-labelledby="recent-orders-title">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 p-lg-4 pb-3">
            <div>
                <h2 class="h5 mb-1" id="recent-orders-title">Pesanan terbaru</h2>
                <p class="small text-muted mb-0">Maksimal lima pesanan terakhir dari akun Anda.</p>
            </div>
            <a href="{{ route('customer.transactions.index') }}" class="btn btn-sm btn-outline-washify">
                Riwayat transaksi
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="empty-state pt-3">
                <div class="empty-state-icon"><i class="bi bi-bag"></i></div>
                <h3 class="h6">Belum ada pesanan</h3>
                <p class="small text-muted mb-3">Pesanan Anda akan tampil di sini setelah dicatat.</p>
                <a href="{{ route('services') }}" class="btn btn-sm btn-washify">Jelajahi layanan</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-washify align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Invoice</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Layanan</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $order->invoice_number }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                                <td>{{ $order->details->pluck('service.service_name')->filter()->unique()->implode(', ') ?: 'Rincian belum tersedia' }}</td>
                                <td class="text-nowrap">{{ \App\Support\Format::rupiah($order->total_price) }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $order->status_badge }}">{{ $order->status_label }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-outline-washify">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 pt-0">
                <a href="{{ route('customer.orders.index') }}" class="btn btn-sm btn-outline-washify">
                    Lihat semua pesanan
                </a>
            </div>
        @endif
    </section>
@endsection
