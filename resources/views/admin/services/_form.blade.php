@php
    $editing = $service->exists;
    $action = $editing
        ? route('admin.services.update', $service)
        : route('admin.services.store');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 mb-1">{{ $editing ? 'Edit Layanan' : 'Tambah Layanan' }}</h1>
        <p class="text-muted mb-0">Isi rincian layanan laundry.</p>
    </div>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1">Data belum dapat disimpan.</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-washify p-3 p-lg-4">
    <form method="POST" action="{{ $action }}" data-loading>
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="service_name" class="form-label">Nama layanan</label>
            <input
                type="text"
                id="service_name"
                name="service_name"
                value="{{ old('service_name', $service->service_name) }}"
                class="form-control @error('service_name') is-invalid @enderror"
                maxlength="100"
                required
            >
            @error('service_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                class="form-control @error('description') is-invalid @enderror"
                maxlength="5000"
            >{{ old('description', $service->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6 mb-3">
                <label for="price" class="form-label">Harga (Rp)</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price', $service->price) }}"
                    class="form-control @error('price') is-invalid @enderror"
                    min="0.01"
                    max="9999999999.99"
                    step="0.01"
                    required
                >
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="unit" class="form-label">Satuan</label>
                <select
                    id="unit"
                    name="unit"
                    class="form-select @error('unit') is-invalid @enderror"
                    required
                >
                    <option value="">Pilih satuan</option>
                    @foreach (\App\Models\Service::UNITS as $value => $label)
                        <option value="{{ $value }}" @selected(old('unit', $service->unit) === $value)>
                            {{ ucfirst($label) }}
                        </option>
                    @endforeach
                </select>
                @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6 mb-3">
                <label for="estimated_days" class="form-label">Estimasi pengerjaan (hari)</label>
                <input
                    type="number"
                    id="estimated_days"
                    name="estimated_days"
                    value="{{ old('estimated_days', $service->estimated_days ?? 2) }}"
                    class="form-control @error('estimated_days') is-invalid @enderror"
                    min="1"
                    max="65535"
                    step="1"
                    required
                >
                @error('estimated_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="form-check-input @error('is_active') is-invalid @enderror"
                        @checked((bool) old('is_active', $service->exists ? $service->is_active : true))
                    >
                    <label class="form-check-label" for="is_active">Layanan aktif</label>
                    @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-washify" data-loading-text="Menyimpan...">
            <i class="bi bi-check2 me-1"></i> {{ $editing ? 'Simpan Perubahan' : 'Tambah Layanan' }}
        </button>
    </form>
</div>
