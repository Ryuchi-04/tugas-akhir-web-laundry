@extends('layouts.app')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Detail Pesanan</h1>
            <p class="text-muted mb-0">{{ $order->invoice_number }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Status pesanan belum dapat diperbarui.</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
            <div>
                <div class="text-muted small mb-1">Status pesanan</div>
                <span class="badge text-bg-{{ $order->status_badge }}">{{ $order->status_label }}</span>
            </div>
            <div>
                <div class="text-muted small mb-1">Status pembayaran</div>
                <span class="badge text-bg-{{ $order->payment_badge }}">{{ $order->payment_label }}</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="h6 mb-3">Informasi Pesanan</h2>
                <dl class="row small mb-0">
                    <dt class="col-6 text-muted fw-normal">Nomor invoice</dt>
                    <dd class="col-6 text-end">{{ $order->invoice_number }}</dd>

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

                    <dt class="col-6 text-muted fw-normal">Total pesanan</dt>
                    <dd class="col-6 text-end fw-semibold">{{ \App\Support\Format::rupiah($order->total_price) }}</dd>
                </dl>
            </div>
            <div class="col-lg-6">
                <h2 class="h6 mb-3">Informasi Pelanggan</h2>
                <dl class="row small mb-0">
                    <dt class="col-4 text-muted fw-normal">Nama</dt>
                    <dd class="col-8">{{ $order->user->name }}</dd>

                    <dt class="col-4 text-muted fw-normal">Email</dt>
                    <dd class="col-8">{{ $order->user->email }}</dd>

                    <dt class="col-4 text-muted fw-normal">Telepon</dt>
                    <dd class="col-8">{{ $order->user->phone ?: '—' }}</dd>
                </dl>
            </div>
        </div>

        @if ($order->notes)
            <div class="small text-muted border-top pt-3 mt-3">
                <span class="fw-semibold">Catatan pesanan:</span> {{ $order->notes }}
            </div>
        @endif
    </div>

    <div class="card card-washify overflow-hidden mb-4">
        <div class="p-3 p-lg-4 border-bottom">
            <h2 class="h5 mb-0">Rincian Layanan</h2>
        </div>
        @if ($order->details->isEmpty())
            @include('partials.empty-state', [
                'icon' => 'bi-basket',
                'title' => 'Tidak ada rincian layanan',
            ])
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
                        @foreach ($order->details as $detail)
                            <tr>
                                <td>{{ $detail->service->service_name }}</td>
                                <td>
                                    {{ \App\Support\Format::qty($detail->quantity) }}
                                    {{ $detail->service->unit }}
                                </td>
                                <td>{{ \App\Support\Format::rupiah($detail->unit_price) }}</td>
                                <td class="text-end text-nowrap">{{ \App\Support\Format::rupiah($detail->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card card-washify overflow-hidden mb-4">
        <div class="p-3 p-lg-4 border-bottom">
            <h2 class="h5 mb-0">Informasi Pembayaran</h2>
        </div>
        @if ($order->payments->isEmpty())
            @include('partials.empty-state', [
                'icon' => 'bi-credit-card',
                'title' => 'Belum ada transaksi pembayaran',
                'text' => 'Status pelunasan saat ini: ' . $order->payment_label . '.',
            ])
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nomor transaksi</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Status pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->payments as $payment)
                            <tr>
                                <td class="fw-semibold">{{ $payment->transaction_number }}</td>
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
        @endif
    </div>

    <div class="card card-washify overflow-hidden mb-4">
        <div class="p-3 p-lg-4 border-bottom">
            <h2 class="h5 mb-0">Riwayat Status</h2>
        </div>
        @if ($order->statusHistories->isEmpty())
            @include('partials.empty-state', [
                'icon' => 'bi-clock-history',
                'title' => 'Belum ada riwayat status',
            ])
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Status</th>
                            <th scope="col">Diubah oleh</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->statusHistories as $history)
                            <tr>
                                <td class="text-nowrap">
                                    {{ \Illuminate\Support\Carbon::parse($history->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <span class="badge text-bg-{{ \App\Models\Order::ORDER_STATUS_BADGES[$history->status] ?? 'secondary' }}">
                                        {{ $history->status_label }}
                                    </span>
                                </td>
                                <td>{{ $history->changer?->name ?? 'Sistem' }}</td>
                                <td>{{ $history->description ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card card-washify p-3 p-lg-4">
        <h2 class="h5 mb-1">Perbarui Status Pesanan</h2>
        <p class="text-muted small mb-3">Perubahan akan langsung terlihat di halaman Pesanan Saya pelanggan.</p>
        <form
            method="POST"
            action="{{ route('admin.orders.status.update', $order) }}"
            class="row g-3 align-items-end"
            data-confirm="Status pesanan akan diperbarui. Jika memilih Dibatalkan, pesanan akan dibatalkan. Lanjutkan?"
            data-confirm-title="Konfirmasi Perubahan Status"
            data-confirm-ok="Ya, perbarui status"
        >
            @csrf
            @method('PATCH')
            <div class="col-md-8">
                <label for="order_status" class="form-label">Status baru</label>
                <select id="order_status" name="order_status" class="form-select @error('order_status') is-invalid @enderror" required>
                    @foreach (\App\Models\Order::ORDER_STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(old('order_status', $order->order_status) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('order_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-washify w-100" data-loading-text="Memperbarui...">
                    <i class="bi bi-arrow-repeat me-1"></i> Simpan Status
                </button>
            </div>
        </form>
    </div>
@endsection
