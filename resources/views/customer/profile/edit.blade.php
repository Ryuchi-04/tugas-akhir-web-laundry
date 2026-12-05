@extends('layouts.app')

@section('title', 'Edit Profil')
@section('page_title', 'Edit Profil')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Edit Profil</h1>
            <p class="text-muted mb-0">Perbarui informasi kontak dan keamanan akun Anda.</p>
        </div>
        <a href="{{ route('customer.profile') }}" class="btn btn-outline-washify">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Profil
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Perubahan belum dapat disimpan.</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-washify p-3 p-lg-4 mb-4">
        <h2 class="h5 mb-1">Informasi Profil</h2>
        <p class="text-muted small mb-4">Pastikan alamat email aktif dan belum digunakan akun lain.</p>

        <form method="POST" action="{{ route('customer.profile.update') }}" data-loading>
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="name" class="form-label">Nama lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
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
                    value="{{ old('email', $user->email) }}"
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
                    value="{{ old('phone', $user->phone) }}"
                    class="form-control @error('phone') is-invalid @enderror"
                    placeholder="081234567890"
                    autocomplete="tel"
                    maxlength="20"
                    required
                >
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="address" class="form-label">Alamat</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    class="form-control @error('address') is-invalid @enderror"
                    autocomplete="street-address"
                    maxlength="500"
                    required
                >{{ old('address', $user->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-washify" data-loading-text="Menyimpan...">
                <i class="bi bi-check2 me-1"></i> Simpan Profil
            </button>
        </form>
    </div>

    <div class="card card-washify p-3 p-lg-4">
        <h2 class="h5 mb-1">Ubah Password</h2>
        <p class="text-muted small mb-4">Masukkan password saat ini untuk mengatur password baru.</p>

        <form method="POST" action="{{ route('customer.profile.password.update') }}" data-loading>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="current_password" class="form-label">Password saat ini</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    class="form-control @error('current_password') is-invalid @enderror"
                    autocomplete="current-password"
                    required
                >
                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password baru</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi password baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn btn-outline-washify" data-loading-text="Memperbarui...">
                <i class="bi bi-shield-lock me-1"></i> Ubah Password
            </button>
        </form>
    </div>
@endsection
