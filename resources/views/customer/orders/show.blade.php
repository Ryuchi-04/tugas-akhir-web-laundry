@extends('layouts.app')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Detail Pesanan</h1>
            <p class="text-muted mb-0">{{ $order->invoice_number }}</p>
        </div>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-washify">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan Saya
        </a>
    </div>

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
            <div>
                <div class="text-muted small mb-1">Nomor Pesanan</div>
                <div class="fw-semibold">{{ $order->invoice_number }}</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge text-bg-{{ $order->status_badge }}">{{ $order->status_label }}</span>
                <span class="badge text-bg-{{ $order->payment_badge }}">{{ $order->payment_label }}</span>
            </div>
        </div>

        <dl class="row mb-0">
            <dt class="col-sm-4 text-muted fw-normal">Tanggal pesanan</dt>
            <dd class="col-sm-8">
                {{ \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y') }}
            </dd>

            <dt class="col-sm-4 text-muted fw-normal">Estimasi selesai</dt>
            <dd class="col-sm-8">
                {{ $order->estimated_completion
                    ? \Illuminate\Support\Carbon::parse($order->estimated_completion)->format('d/m/Y')
                    : 'Belum ditentukan' }}
            </dd>

            <dt class="col-sm-4 text-muted fw-normal">Total harga</dt>
            <dd class="col-sm-8 fw-semibold">{{ \App\Support\Format::rupiah($order->total_price) }}</dd>
        </dl>
    </div>

    <div class="card card-washify overflow-hidden">
        <div class="p-3 p-lg-4 border-bottom">
            <h2 class="h5 mb-0">Rincian Layanan</h2>
        </div>
        @if ($order->details->isEmpty())
            <p class="text-muted p-3 p-lg-4 mb-0">Belum ada rincian layanan pada pesanan ini.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama layanan</th>
                            <th scope="col">Berat / jumlah</th>
                            <th scope="col">Harga satuan</th>
                            <th scope="col" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->details as $detail)
                            <tr>
                                <td>{{ $detail->service->service_name }}</td>
                                <td class="text-nowrap">
                                    {{ \App\Support\Format::qty($detail->quantity) }}
                                    {{ $detail->service->unit }}
                                </td>
                                <td class="text-nowrap">{{ \App\Support\Format::rupiah($detail->unit_price) }}</td>
                                <td class="text-end text-nowrap">{{ \App\Support\Format::rupiah($detail->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th scope="row" colspan="3" class="text-end">Total Pesanan</th>
                            <th class="text-end text-nowrap">{{ \App\Support\Format::rupiah($order->total_price) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

    @if ($order->notes)
        <div class="card card-washify p-3 p-lg-4 mt-4">
            <h2 class="h6 mb-2">Catatan Pesanan</h2>
            <p class="text-muted mb-0">{{ $order->notes }}</p>
        </div>
    @endif
@endsection
