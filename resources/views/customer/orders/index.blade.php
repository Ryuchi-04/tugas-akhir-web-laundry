@extends('layouts.app')

@section('title', 'Pesanan Saya')
@section('page_title', 'Pesanan Saya')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Pesanan Saya</h1>
            <p class="text-muted mb-0">Pantau status pengerjaan dan rincian layanan dari pesanan Anda.</p>
        </div>
        <a href="{{ route('services') }}" class="btn btn-washify">
            <i class="bi bi-basket me-1"></i> Lihat Daftar Layanan
        </a>
    </div>

    @if ($orders->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-bag',
                'title' => 'Belum ada pesanan',
                'text' => 'Pesanan yang Anda buat akan muncul di halaman ini.',
            ])
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($orders as $order)
                <article class="card card-washify p-3 p-lg-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
                        <div>
                            <div class="text-muted small mb-1">Nomor Pesanan</div>
                            <div class="fw-semibold">{{ $order->invoice_number }}</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge text-bg-{{ $order->status_badge }}">{{ $order->status_label }}</span>
                            <span class="badge text-bg-{{ $order->payment_badge }}">{{ $order->payment_label }}</span>
                            <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-outline-washify">
                                Detail
                            </a>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <h2 class="h6 mb-3">Rincian Layanan</h2>
                            <ul class="list-unstyled mb-0">
                                @foreach ($order->details as $detail)
                                    <li class="d-flex justify-content-between gap-3 mb-2">
                                        <span>
                                            {{ $detail->service->service_name }}
                                            <span class="text-muted">
                                                ({{ \App\Support\Format::qty($detail->quantity) }}
                                                {{ $detail->service->unit }})
                                            </span>
                                        </span>
                                        <span class="text-nowrap">{{ \App\Support\Format::rupiah($detail->subtotal) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-md-5">
                            <h2 class="h6 mb-3">Informasi Pesanan</h2>
                            <dl class="row small mb-0">
                                <dt class="col-6 text-muted fw-normal">Tanggal pesanan</dt>
                                <dd class="col-6 text-end">
                                    {{ \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y') }}
                                </dd>

                                <dt class="col-6 text-muted fw-normal">Estimasi selesai</dt>
                                <dd class="col-6 text-end">
                                    {{ $order->estimated_completion
                                        ? \Illuminate\Support\Carbon::parse($order->estimated_completion)->format('d/m/Y')
                                        : 'Belum ditentukan' }}
                                </dd>

                                <dt class="col-6 text-muted fw-normal">Total</dt>
                                <dd class="col-6 text-end fw-semibold">{{ \App\Support\Format::rupiah($order->total_price) }}</dd>
                            </dl>
                        </div>
                    </div>

                    @if ($order->notes)
                        <div class="small text-muted border-top pt-3 mt-3">
                            <span class="fw-semibold">Catatan:</span> {{ $order->notes }}
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        @if ($orders->hasPages())
            <div class="mt-4">{{ $orders->links() }}</div>
        @endif
    @endif
@endsection
