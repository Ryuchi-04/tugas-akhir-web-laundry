@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Data Pelanggan</h1>
            <p class="text-muted mb-0">Kelola akun pelanggan yang terdaftar.</p>
        </div>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-washify">
            <i class="bi bi-person-plus me-1"></i> Tambah Pelanggan
        </a>
    </div>

    <form method="GET" action="{{ route('admin.customers.index') }}" class="card card-washify p-3 p-lg-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="search" class="form-label">Cari pelanggan</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nama atau email"
                >
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-washify flex-grow-1">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary" aria-label="Hapus pencarian">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>

    @if ($customers->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-people',
                'title' => 'Pelanggan tidak ditemukan',
                'text' => 'Coba ubah kata pencarian atau tambahkan pelanggan baru.',
            ])
        </div>
    @else
        <div class="card card-washify overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">Nomor telepon</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Tanggal bergabung</th>
                            <th scope="col">Pesanan</th>
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td class="fw-semibold">{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->phone ?: '—' }}</td>
                                <td class="text-truncate" style="max-width: 220px;" title="{{ $customer->address }}">
                                    {{ $customer->address ?: '—' }}
                                </td>
                                <td class="text-nowrap">{{ $customer->created_at->format('d/m/Y') }}</td>
                                <td><span class="badge text-bg-info">{{ $customer->orders_count }}</span></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-washify">Detail</a>
                                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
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
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                disabled
                                                title="Pelanggan memiliki riwayat pesanan"
                                            >
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($customers->hasPages())
            <div class="mt-4">{{ $customers->links() }}</div>
        @endif
    @endif
@endsection
