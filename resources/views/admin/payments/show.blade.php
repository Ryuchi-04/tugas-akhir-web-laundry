@extends('layouts.app')

@section('title', 'Detail Pembayaran')
@section('page_title', 'Detail Pembayaran')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Detail Pembayaran</h1>
            <p class="text-muted mb-0">{{ $payment->transaction_number }}</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pembayaran
        </a>
    </div>

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
            <div>
                <div class="text-muted small mb-1">Status pembayaran</div>
                <span class="badge text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span>
            </div>
            <div>
                <div class="text-muted small mb-1">Status pembayaran pesanan</div>
                <span class="badge text-bg-{{ $payment->order->payment_badge }}">{{ $payment->order->payment_label }}</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="h6 mb-3">Informasi Transaksi</h2>
                <dl class="row small mb-0">
                    <dt class="col-6 text-muted fw-normal">Nomor transaksi</dt>
                    <dd class="col-6 text-end">{{ $payment->transaction_number }}</dd>

                    <dt class="col-6 text-muted fw-normal">Tanggal pembayaran</dt>
                    <dd class="col-6 text-end">
                        {{ \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y H:i') }}
                    </dd>

                    <dt class="col-6 text-muted fw-normal">Metode pembayaran</dt>
                    <dd class="col-6 text-end">{{ $payment->method_label }}</dd>

                    <dt class="col-6 text-muted fw-normal">Jumlah pembayaran</dt>
                    <dd class="col-6 text-end fw-semibold">{{ \App\Support\Format::rupiah($payment->amount) }}</dd>
                </dl>
            </div>
            <div class="col-lg-6">
                <h2 class="h6 mb-3">Informasi Pesanan & Pelanggan</h2>
                <dl class="row small mb-0">
                    <dt class="col-4 text-muted fw-normal">Nomor invoice</dt>
                    <dd class="col-8">{{ $payment->order->invoice_number }}</dd>

                    <dt class="col-4 text-muted fw-normal">Pelanggan</dt>
                    <dd class="col-8">{{ $payment->order->user->name }}</dd>

                    <dt class="col-4 text-muted fw-normal">Total pesanan</dt>
                    <dd class="col-8">{{ \App\Support\Format::rupiah($payment->order->total_price) }}</dd>

                    <dt class="col-4 text-muted fw-normal">Status pesanan</dt>
                    <dd class="col-8">
                        <span class="badge text-bg-{{ $payment->order->status_badge }}">{{ $payment->order->status_label }}</span>
                    </dd>
                </dl>
            </div>
        </div>

        @if ($payment->proof_of_payment)
            <div class="small border-top pt-3 mt-3">
                Bukti pembayaran: <span class="text-muted">{{ $payment->proof_of_payment }}</span>
            </div>
        @endif
    </div>

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <h2 class="h6 mb-3">Rincian Layanan Pesanan</h2>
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

    <div class="card card-washify overflow-hidden mb-4">
        <div class="p-3 p-lg-4 border-bottom">
            <h2 class="h5 mb-0">Riwayat Pembayaran Pesanan</h2>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nomor transaksi</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Metode</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payment->order->payments as $relatedPayment)
                        <tr>
                            <td>
                                @if ($relatedPayment->is($payment))
                                    <span class="fw-semibold">{{ $relatedPayment->transaction_number }}</span>
                                @else
                                    <a href="{{ route('admin.payments.show', $relatedPayment) }}">
                                        {{ $relatedPayment->transaction_number }}
                                    </a>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                {{ \Illuminate\Support\Carbon::parse($relatedPayment->payment_date)->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $relatedPayment->method_label }}</td>
                            <td class="text-nowrap">{{ \App\Support\Format::rupiah($relatedPayment->amount) }}</td>
                            <td>
                                <span class="badge text-bg-{{ $relatedPayment->status_badge }}">
                                    {{ $relatedPayment->status_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-washify p-3 p-lg-4">
        <h2 class="h5 mb-1">Konfirmasi Pembayaran</h2>
        @if ($payment->payment_status === \App\Models\Payment::STATUS_WAITING)
            <p class="text-muted small mb-3">
                Konfirmasi hanya mengubah status transaksi. Nominal pembayaran dan status pengerjaan pesanan tidak diubah.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <form
                    method="POST"
                    action="{{ route('admin.payments.status.update', $payment) }}"
                    data-confirm="Konfirmasi pembayaran sebesar {{ \App\Support\Format::rupiah($payment->amount) }} sebagai lunas?"
                    data-confirm-title="Konfirmasi Pembayaran"
                    data-confirm-ok="Ya, lunas"
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Models\Payment::STATUS_PAID }}">
                    <button type="submit" class="btn btn-washify">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Lunas
                    </button>
                </form>
                <form
                    method="POST"
                    action="{{ route('admin.payments.status.update', $payment) }}"
                    data-confirm="Tolak pembayaran ini? Status ringkasan pesanan akan dihitung ulang."
                    data-confirm-title="Tolak Pembayaran"
                    data-confirm-ok="Ya, tolak"
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Models\Payment::STATUS_REJECTED }}">
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> Tolak Pembayaran
                    </button>
                </form>
            </div>
        @else
            <p class="text-muted mb-0">
                Status transaksi ini sudah diproses dan tidak dapat diubah kembali.
            </p>
        @endif
    </div>
@endsection
