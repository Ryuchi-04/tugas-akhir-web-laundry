@php
    $editing = $customer->exists;
    $action = $editing
        ? route('admin.customers.update', $customer)
        : route('admin.customers.store');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 mb-1">{{ $editing ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}</h1>
        <p class="text-muted mb-0">Lengkapi informasi akun pelanggan.</p>
    </div>
    <a
        href="{{ $editing ? route('admin.customers.show', $customer) : route('admin.customers.index') }}"
        class="btn btn-outline-secondary"
    >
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
            <label for="name" class="form-label">Nama lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $customer->name) }}"
                class="form-control @error('name') is-invalid @enderror"
                autocomplete="name"
                maxlength="100"
                required
            >
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $customer->email) }}"
                class="form-control @error('email') is-invalid @enderror"
                autocomplete="email"
                maxlength="255"
                required
            >
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Nomor telepon</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone', $customer->phone) }}"
                class="form-control @error('phone') is-invalid @enderror"
                placeholder="081234567890"
                autocomplete="tel"
                maxlength="20"
                required
            >
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea
                id="address"
                name="address"
                rows="3"
                class="form-control @error('address') is-invalid @enderror"
                autocomplete="street-address"
                maxlength="500"
                required
            >{{ old('address', $customer->address) }}</textarea>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">{{ $editing ? 'Password baru (opsional)' : 'Password' }}</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                autocomplete="new-password"
                minlength="8"
                @required(! $editing)
            >
            @if ($editing)
                <div class="form-text">Kosongkan jika password tidak ingin diubah.</div>
            @else
                <div class="form-text">Password minimal 8 karakter.</div>
            @endif
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi password{{ $editing ? ' baru' : '' }}</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                autocomplete="new-password"
                minlength="8"
                @required(! $editing)
            >
        </div>

        <button type="submit" class="btn btn-washify" data-loading-text="Menyimpan...">
            <i class="bi bi-check2 me-1"></i> {{ $editing ? 'Simpan Perubahan' : 'Tambah Pelanggan' }}
        </button>
    </form>
</div>
