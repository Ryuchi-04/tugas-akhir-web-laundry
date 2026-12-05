@extends('layouts.app')

@section('title', 'Laporan Admin')
@section('page_title', 'Laporan')

@push('styles')
    <style>
        @media print {
            @page { margin: 12mm; }
            .sidebar, .sidebar-offcanvas, .topbar, .report-no-print, .pagination { display: none !important; }
            .app-main { margin: 0 !important; }
            .app-content { padding: 0 !important; }
            .card { box-shadow: none !important; break-inside: avoid; }
            .table-responsive { overflow: visible !important; }
        }
    </style>
@endpush

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Laporan Admin</h1>
            <p class="text-muted mb-0">
                Periode:
                @if ($startDate || $endDate)
                    {{ $startDate ? \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') : 'Tanpa batas awal' }}
                    &ndash;
                    {{ $endDate ? \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') : 'Tanpa batas akhir' }}
                @else
                    Semua periode
                @endif
            </p>
        </div>
        @if ($printMode)
            <button type="button" class="btn btn-outline-washify report-no-print" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </button>
        @else
            <a
                href="{{ route('admin.reports.print', array_filter(['start_date' => $startDate, 'end_date' => $endDate])) }}"
                target="_blank"
                rel="noopener"
                class="btn btn-outline-washify report-no-print"
            >
                <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
            </a>
        @endif
    </div>

    @unless ($printMode)
        <form method="GET" action="{{ route('admin.reports.index') }}" class="card card-washify p-3 p-lg-4 mb-4 report-no-print">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Tanggal awal</label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date', $startDate) }}"
                        class="form-control @error('start_date') is-invalid @enderror"
                    >
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Tanggal akhir</label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date', $endDate) }}"
                        class="form-control @error('end_date') is-invalid @enderror"
                    >
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-washify flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Terapkan Periode
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary" aria-label="Hapus filter tanggal">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    @endunless

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-washify p-3 p-lg-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary flex-shrink-0" style="width: 2.75rem; height: 2.75rem;">
                        <i class="bi bi-receipt"></i>
                    </span>
                    <div>
                        <div class="small text-muted">Total transaksi</div>
                        <div class="h4 mb-0">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
                        <div class="small text-muted">berdasarkan tanggal pembayaran</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-washify p-3 p-lg-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success flex-shrink-0" style="width: 2.75rem; height: 2.75rem;">
                        <i class="bi bi-cash-stack"></i>
                    </span>
                    <div>
                        <div class="small text-muted">Total pendapatan lunas</div>
                        <div class="h4 mb-0">{{ \App\Support\Format::rupiah($totalIncome) }}</div>
                        <div class="small text-muted">hanya transaksi berstatus lunas</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-washify p-3 p-lg-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info-subtle text-info flex-shrink-0" style="width: 2.75rem; height: 2.75rem;">
                        <i class="bi bi-bag-check"></i>
                    </span>
                    <div>
                        <div class="small text-muted">Total pesanan</div>
                        <div class="h4 mb-0">{{ number_format($totalOrders, 0, ',', '.') }}</div>
                        <div class="small text-muted">berdasarkan tanggal pesanan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card card-washify p-3 p-lg-4 h-100">
                <h2 class="h5 mb-3">Pesanan berdasarkan status</h2>
                <div class="row g-2">
                    @foreach ($orderCounts as $status => $count)
                        <div class="col-sm-6 col-xl-4">
                            <div class="d-flex justify-content-between align-items-center border rounded p-2 h-100">
                                <span class="small">{{ \App\Models\Order::ORDER_STATUSES[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
                                <span class="badge text-bg-{{ \App\Models\Order::ORDER_STATUS_BADGES[$status] ?? 'secondary' }}">
                                    {{ number_format($count, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-washify p-3 p-lg-4 h-100">
                <h2 class="h5 mb-3">Pendapatan berdasarkan metode</h2>
                <div class="list-group list-group-flush">
                    @foreach ($revenueByMethod as $method => $amount)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span>{{ \App\Models\Payment::METHODS[$method] ?? ucfirst($method) }}</span>
                            <span class="fw-semibold">{{ \App\Support\Format::rupiah($amount) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="small text-muted mt-2">Hanya pembayaran berstatus lunas yang dihitung.</div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1">Riwayat transaksi</h2>
            <p class="small text-muted mb-0">Daftar difilter berdasarkan tanggal pembayaran; seluruh status tetap ditampilkan.</p>
        </div>
    </div>

    @if ($payments->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-bar-chart-line',
                'title' => 'Tidak ada transaksi pada periode ini',
                'text' => 'Pilih periode tanggal lain untuk melihat transaksi.',
            ])
        </div>
    @else
        <div class="card card-washify overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nomor transaksi</th>
                            <th scope="col">Nomor invoice</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Tanggal pembayaran</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $payment->transaction_number }}</td>
                                <td class="text-nowrap">{{ $payment->order->invoice_number }}</td>
                                <td>{{ $payment->order->user->name }}</td>
                                <td class="text-nowrap">
                                    {{ \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y H:i') }}
                                </td>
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
        </div>

        @if (! $printMode && $payments->hasPages())
            <div class="mt-4 report-pagination">{{ $payments->links() }}</div>
        @endif
    @endif
@endsection
