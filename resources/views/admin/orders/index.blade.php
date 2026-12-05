@extends('layouts.app')

@section('title', 'Manajemen Pesanan')
@section('page_title', 'Manajemen Pesanan')

@section('main')
    <div class="mb-4">
        <h1 class="h4 mb-1">Manajemen Pesanan</h1>
        <p class="text-muted mb-0">Pantau pesanan pelanggan, status pengerjaan, dan pembayaran.</p>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="card card-washify p-3 p-lg-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-6">
                <label for="search" class="form-label">Cari pesanan</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nomor invoice atau nama pelanggan"
                >
            </div>
            <div class="col-lg-4">
                <label for="status" class="form-label">Status pesanan</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::ORDER_STATUSES as $value => $label)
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
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary" aria-label="Hapus filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>

    @if ($orders->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-receipt',
                'title' => 'Pesanan tidak ditemukan',
                'text' => 'Ubah pencarian atau filter status untuk melihat pesanan lainnya.',
            ])
        </div>
    @else
        <div class="card card-washify overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nomor invoice</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Tanggal pesanan</th>
                            <th scope="col">Estimasi selesai</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status pesanan</th>
                            <th scope="col">Pembayaran</th>
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $order->invoice_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td class="text-nowrap">
                                    {{ \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y') }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $order->estimated_completion
                                        ? \Illuminate\Support\Carbon::parse($order->estimated_completion)->format('d/m/Y')
                                        : 'Belum ditentukan' }}
                                </td>
                                <td class="text-nowrap">{{ \App\Support\Format::rupiah($order->total_price) }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $order->status_badge }}">{{ $order->status_label }}</span>
                                </td>
                                <td>
                                    <span class="badge text-bg-{{ $order->payment_badge }}">{{ $order->payment_label }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-washify text-nowrap">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($orders->hasPages())
            <div class="mt-4">{{ $orders->links() }}</div>
        @endif
    @endif
@endsection
