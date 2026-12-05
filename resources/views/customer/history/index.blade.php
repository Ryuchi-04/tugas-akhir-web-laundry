@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')

@section('main')
    @php
        $transactionsIndexRoute = request()->routeIs('customer.transactions.*')
            ? 'customer.transactions.index'
            : 'customer.history';
        $transactionShowRoute = request()->routeIs('customer.transactions.*')
            ? 'customer.transactions.show'
            : 'customer.history.show';
    @endphp

    <div class="mb-4">
        <h1 class="h4 mb-1">Riwayat Transaksi</h1>
        <p class="text-muted mb-0">Cari dan lihat pembayaran untuk pesanan Anda.</p>
    </div>

    <form method="GET" action="{{ route($transactionsIndexRoute) }}" class="card card-washify p-3 p-lg-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-6">
                <label for="search" class="form-label">Cari transaksi</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nomor transaksi, nomor pesanan, atau layanan"
                >
            </div>
            <div class="col-lg-4">
                <label for="status" class="form-label">Status pembayaran</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-washify flex-grow-1">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route($transactionsIndexRoute) }}" class="btn btn-outline-secondary" aria-label="Hapus filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>

    @if ($payments->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-clock-history',
                'title' => 'Transaksi tidak ditemukan',
                'text' => 'Transaksi yang cocok dengan pencarian Anda akan muncul di sini.',
            ])
        </div>
    @else
        <div class="card card-washify overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Transaksi / Pesanan</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Layanan</th>
                            <th scope="col">Total pembayaran</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                $serviceNames = $payment->order->details
                                    ->pluck('service.service_name')
                                    ->filter()
                                    ->unique()
                                    ->implode(', ');
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $payment->transaction_number }}</div>
                                    <div class="small text-muted">{{ $payment->order->invoice_number }}</div>
                                </td>
                                <td class="text-nowrap">
                                    {{ \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y H:i') }}
                                </td>
                                <td>{{ $serviceNames ?: 'Tidak ada rincian layanan' }}</td>
                                <td class="text-nowrap fw-semibold">{{ \App\Support\Format::rupiah($payment->amount) }}</td>
                                <td>{{ $payment->method_label }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span>
                                    @if ($payment->order->payment_status !== $payment->payment_status)
                                        <span class="badge text-bg-{{ $payment->order->payment_badge }}">
                                            {{ $payment->order->payment_label }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a
                                        href="{{ route($transactionShowRoute, $payment) }}"
                                        class="btn btn-sm btn-outline-washify text-nowrap"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($payments->hasPages())
            <div class="mt-4">{{ $payments->links() }}</div>
        @endif
    @endif
@endsection
