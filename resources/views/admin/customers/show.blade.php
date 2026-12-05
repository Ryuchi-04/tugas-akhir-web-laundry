@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Detail Pelanggan')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Detail Pelanggan</h1>
            <p class="text-muted mb-0">Informasi akun dan riwayat pesanan.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-washify">
                <i class="bi bi-pencil-square me-1"></i> Edit Pelanggan
            </a>
            @if ((int) $customer->orders_count === 0)
                <form
                    method="POST"
                    action="{{ route('admin.customers.destroy', $customer) }}"
                    data-confirm="Hapus data pelanggan {{ $customer->name }}?"
                    data-confirm-title="Hapus Pelanggan"
                    data-confirm-ok="Ya, hapus"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                </form>
            @else
                <button type="button" class="btn btn-outline-danger" disabled title="Pelanggan memiliki riwayat pesanan">
                    Hapus
                </button>
            @endif
        </div>
    </div>

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <h2 class="h5 mb-3">{{ $customer->name }}</h2>
        <dl class="row mb-0">
            <dt class="col-sm-3 text-muted fw-normal">Email</dt>
            <dd class="col-sm-9">{{ $customer->email }}</dd>

            <dt class="col-sm-3 text-muted fw-normal">Nomor telepon</dt>
            <dd class="col-sm-9">{{ $customer->phone ?: 'Belum diisi' }}</dd>

            <dt class="col-sm-3 text-muted fw-normal">Alamat</dt>
            <dd class="col-sm-9">{{ $customer->address ?: 'Belum diisi' }}</dd>

            <dt class="col-sm-3 text-muted fw-normal">Tanggal bergabung</dt>
            <dd class="col-sm-9">{{ $customer->created_at->format('d/m/Y H:i') }}</dd>
        </dl>
    </div>

    <div class="card card-washify overflow-hidden">
        <div class="p-3 p-lg-4 border-bottom">
            <h2 class="h5 mb-0">Riwayat Pesanan</h2>
        </div>

        @if ($orders->isEmpty())
            @include('partials.empty-state', [
                'icon' => 'bi-receipt',
                'title' => 'Belum ada pesanan',
                'text' => 'Riwayat pesanan pelanggan akan tampil di sini.',
            ])
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nomor pesanan</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Status pesanan</th>
                            <th scope="col">Status pembayaran</th>
                            <th scope="col" class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->invoice_number }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                                <td><span class="badge text-bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                                <td><span class="badge text-bg-{{ $order->payment_badge }}">{{ $order->payment_label }}</span></td>
                                <td class="text-end text-nowrap">{{ \App\Support\Format::rupiah($order->total_price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-3">{{ $orders->links() }}</div>
            @endif
        @endif
    </div>
@endsection
