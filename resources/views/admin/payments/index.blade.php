@extends('layouts.app')

@section('title', 'Manajemen Pembayaran')
@section('page_title', 'Manajemen Pembayaran')

@section('main')
    <div class="mb-4">
        <h1 class="h4 mb-1">Manajemen Pembayaran</h1>
        <p class="text-muted mb-0">Tinjau pembayaran transaksi dan status konfirmasinya.</p>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="card card-washify p-3 p-lg-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-5">
                <label for="search" class="form-label">Cari pembayaran</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nomor transaksi, invoice, atau nama pelanggan"
                >
            </div>
            <div class="col-lg-3">
                <label for="status" class="form-label">Status pembayaran</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Payment::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2">
                <label for="method" class="form-label">Metode</label>
                <select id="method" name="method" class="form-select">
                    <option value="">Semua metode</option>
                    @foreach (\App\Models\Payment::METHODS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['method'] ?? '') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-washify flex-grow-1">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary" aria-label="Hapus filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>

    @if ($payments->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-credit-card',
                'title' => 'Pembayaran tidak ditemukan',
                'text' => 'Ubah pencarian atau filter untuk melihat pembayaran lainnya.',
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
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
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
                                <td>
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-washify">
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
