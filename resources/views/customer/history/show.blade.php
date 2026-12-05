@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page_title', 'Detail Transaksi')

@section('main')
    @php
        $transactionsIndexRoute = request()->routeIs('customer.transactions.*')
            ? 'customer.transactions.index'
            : 'customer.history';
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Detail Transaksi</h1>
            <p class="text-muted mb-0">{{ $payment->transaction_number }}</p>
        </div>
        <a href="{{ route($transactionsIndexRoute) }}" class="btn btn-outline-washify">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
    </div>

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
            <div>
                <div class="text-muted small mb-1">Nomor Pesanan</div>
                <div class="fw-semibold">{{ $payment->order->invoice_number }}</div>
            </div>
            <span class="badge text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span>
        </div>

        <dl class="row mb-0">
            <dt class="col-sm-4 text-muted fw-normal">Nama pelanggan</dt>
            <dd class="col-sm-8">{{ $payment->order->user->name }}</dd>

            <dt class="col-sm-4 text-muted fw-normal">Tanggal transaksi</dt>
            <dd class="col-sm-8">
                {{ \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y H:i') }}
            </dd>

            <dt class="col-sm-4 text-muted fw-normal">Metode pembayaran</dt>
            <dd class="col-sm-8">{{ $payment->method_label }}</dd>

            <dt class="col-sm-4 text-muted fw-normal">Total pembayaran</dt>
            <dd class="col-sm-8 fw-semibold">{{ \App\Support\Format::rupiah($payment->amount) }}</dd>

            @if ($payment->order->payment_status !== $payment->payment_status)
                <dt class="col-sm-4 text-muted fw-normal">Status pembayaran pesanan</dt>
                <dd class="col-sm-8">
                    <span class="badge text-bg-{{ $payment->order->payment_badge }}">
                        {{ $payment->order->payment_label }}
                    </span>
                </dd>
            @endif

            <dt class="col-sm-4 text-muted fw-normal">Status pesanan</dt>
            <dd class="col-sm-8">
                <span class="badge text-bg-{{ $payment->order->status_badge }}">{{ $payment->order->status_label }}</span>
            </dd>
        </dl>
    </div>

    <div class="card card-washify p-3 p-lg-4">
        <h2 class="h6 mb-3">Rincian Layanan</h2>
        @if ($payment->order->details->isEmpty())
            <p class="text-muted mb-0">Tidak ada rincian layanan untuk pesanan ini.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Layanan</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Harga satuan</th>
                            <th scope="col" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payment->order->details as $detail)
                            <tr>
                                <td>{{ $detail->service->service_name }}</td>
                                <td>
                                    {{ \App\Support\Format::qty($detail->quantity) }}
                                    {{ $detail->service->unit }}
                                </td>
                                <td>{{ \App\Support\Format::rupiah($detail->unit_price) }}</td>
                                <td class="text-end">{{ \App\Support\Format::rupiah($detail->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($payment->order->notes)
            <div class="small text-muted border-top pt-3 mt-3">
                <span class="fw-semibold">Catatan pesanan:</span> {{ $payment->order->notes }}
            </div>
        @endif
    </div>
@endsection
