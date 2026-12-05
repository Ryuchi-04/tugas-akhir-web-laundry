@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-muted mb-0">Ringkasan operasional berdasarkan data terbaru.</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-washify">
            <i class="bi bi-bar-chart-line me-1"></i> Buka laporan
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xxl-5 g-3 mb-4">
        @foreach ([
            ['label' => 'Total pelanggan', 'value' => number_format($totalCustomers, 0, ',', '.'), 'icon' => 'bi-people', 'color' => 'primary'],
            ['label' => 'Total pesanan', 'value' => number_format($totalOrders, 0, ',', '.'), 'icon' => 'bi-receipt', 'color' => 'info'],
            ['label' => 'Sedang diproses', 'value' => number_format($processingOrders, 0, ',', '.'), 'icon' => 'bi-arrow-repeat', 'color' => 'warning'],
            ['label' => 'Pesanan selesai', 'value' => number_format($completedOrders, 0, ',', '.'), 'icon' => 'bi-check2-circle', 'color' => 'success'],
            ['label' => 'Pendapatan lunas', 'value' => \App\Support\Format::rupiah($totalRevenue), 'icon' => 'bi-cash-stack', 'color' => 'success'],
        ] as $stat)
            <div class="col">
                <div class="card card-washify p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-{{ $stat['color'] }}-subtle text-{{ $stat['color'] }} flex-shrink-0" style="width: 2.75rem; height: 2.75rem;">
                            <i class="bi {{ $stat['icon'] }}"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="small text-muted">{{ $stat['label'] }}</div>
                            <div class="h5 mb-0 text-truncate">{{ $stat['value'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-xl-7">
            <section class="card card-washify p-3 p-lg-4 h-100" aria-labelledby="revenue-chart-title">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="h5 mb-1" id="revenue-chart-title">Pendapatan harian</h2>
                        <p class="small text-muted mb-0">Pembayaran lunas selama 7 hari terakhir</p>
                    </div>
                    <i class="bi bi-graph-up-arrow text-success fs-5" aria-hidden="true"></i>
                </div>

                @if ($hasRevenueData)
                    <div class="d-flex align-items-end gap-2" style="height: 190px;" role="img" aria-label="Grafik pendapatan pembayaran lunas">
                        @foreach ($revenueChart as $point)
                            @php
                                $barHeight = $point['amount'] > 0
                                    ? max(6, ($point['amount'] / $chartMax) * 125)
                                    : 3;
                            @endphp
                            <div class="d-flex flex-column align-items-center justify-content-end flex-fill h-100 min-w-0">
                                <span class="small text-muted text-truncate w-100 text-center d-none d-sm-block">
                                    {{ \App\Support\Format::rupiah($point['amount']) }}
                                </span>
                                <div
                                    class="bg-primary rounded-top"
                                    style="width: min(100%, 40px); height: {{ $barHeight }}px;"
                                    title="{{ $point['date']->format('d/m/Y') }}: {{ \App\Support\Format::rupiah($point['amount']) }}"
                                ></div>
                                <span class="small text-muted mt-2">{{ $point['date']->format('d/m') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state py-4">
                        <div class="empty-state-icon"><i class="bi bi-bar-chart-line"></i></div>
                        <h3 class="h6">Belum ada pendapatan lunas</h3>
                        <p class="small text-muted mb-0">Grafik akan terisi setelah pembayaran dikonfirmasi lunas.</p>
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="card card-washify p-3 p-lg-4 h-100" aria-labelledby="order-status-title">
                <h2 class="h5 mb-3" id="order-status-title">Status pesanan</h2>
                <div class="list-group list-group-flush">
                    @foreach (\App\Models\Order::ORDER_STATUSES as $status => $label)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span>{{ $label }}</span>
                            <span class="badge text-bg-{{ \App\Models\Order::ORDER_STATUS_BADGES[$status] }}">
                                {{ number_format($orderCounts->get($status, 0), 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <section class="card card-washify overflow-hidden" aria-labelledby="recent-payments-title">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 p-lg-4 pb-3">
            <div>
                <h2 class="h5 mb-1" id="recent-payments-title">Transaksi terbaru</h2>
                <p class="small text-muted mb-0">Termasuk pembayaran menunggu konfirmasi dan ditolak.</p>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-washify">Semua pembayaran</a>
        </div>

        @if ($recentPayments->isEmpty())
            <div class="empty-state pt-3">
                <div class="empty-state-icon"><i class="bi bi-receipt"></i></div>
                <h3 class="h6">Belum ada transaksi</h3>
                <p class="small text-muted mb-0">Transaksi pelanggan akan ditampilkan di sini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-washify align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Nomor transaksi</th>
                            <th scope="col">Invoice</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentPayments as $payment)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $payment->transaction_number }}</td>
                                <td class="text-nowrap">{{ $payment->order->invoice_number }}</td>
                                <td>{{ $payment->order->user->name }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y H:i') }}</td>
                                <td>{{ $payment->method_label }}</td>
                                <td class="text-nowrap">{{ \App\Support\Format::rupiah($payment->amount) }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
