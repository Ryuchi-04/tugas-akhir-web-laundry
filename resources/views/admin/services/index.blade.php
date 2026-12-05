@extends('layouts.app')

@section('title', 'Manajemen Layanan')
@section('page_title', 'Manajemen Layanan')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Manajemen Layanan</h1>
            <p class="text-muted mb-0">Kelola layanan laundry dan status ketersediaannya.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-washify">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>

    <form method="GET" action="{{ route('admin.services.index') }}" class="card card-washify p-3 p-lg-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="search" class="form-label">Cari layanan</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    class="form-control"
                    placeholder="Nama atau deskripsi layanan"
                >
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-washify flex-grow-1">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary" aria-label="Hapus pencarian">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </div>
    </form>

    @if ($services->isEmpty())
        <div class="card card-washify">
            @include('partials.empty-state', [
                'icon' => 'bi-basket',
                'title' => 'Layanan tidak ditemukan',
                'text' => 'Ubah kata pencarian atau tambahkan layanan baru.',
            ])
        </div>
    @else
        <div class="card card-washify overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama layanan</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Satuan</th>
                            <th scope="col">Estimasi</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td class="fw-semibold">{{ $service->service_name }}</td>
                                <td class="text-truncate" style="max-width: 260px;" title="{{ $service->description }}">
                                    {{ $service->description ?: '—' }}
                                </td>
                                <td class="text-nowrap">{{ $service->price_formatted }}</td>
                                <td>{{ $service->unit_label }}</td>
                                <td class="text-nowrap">{{ $service->estimate_label }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $service->is_active ? 'success' : 'secondary' }}">
                                        {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    @if ($service->order_details_count > 0)
                                        <div class="small text-muted mt-1">Digunakan dalam pesanan</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-washify">Edit</a>
                                        @if ((int) $service->order_details_count === 0)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.services.destroy', $service) }}"
                                                data-confirm="Hapus layanan {{ $service->service_name }}?"
                                                data-confirm-title="Hapus Layanan"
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
                                                title="Layanan sudah digunakan dalam pesanan"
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

        @if ($services->hasPages())
            <div class="mt-4">{{ $services->links() }}</div>
        @endif
    @endif
@endsection
