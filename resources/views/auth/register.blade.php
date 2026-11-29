@extends('layouts.auth')

@section('title', 'Daftar')

@section('auth_content')
    <h1 class="auth-title">Buat akun pelanggan</h1>
    <p class="text-muted mb-4">Daftar untuk memantau status cucian dan tagihan Anda.</p>

    <form method="POST" action="{{ route('register.store') }}" data-loading novalidate>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Nama sesuai identitas" autocomplete="name" autofocus required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com" autocomplete="email" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Nomor HP</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                       class="form-control @error('phone') is-invalid @enderror"
                       placeholder="081234567890" autocomplete="tel" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea id="address" name="address" rows="2"
                      class="form-control @error('address') is-invalid @enderror"
                      placeholder="Alamat lengkap untuk antar-jemput" required>{{ old('address') }}</textarea>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="password" class="form-label">Password</label>
                <div class="input-group has-validation">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" tabindex="-1" aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Konfirmasi password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" placeholder="Ulangi password" autocomplete="new-password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-washify btn-lg w-100" data-loading-text="Mendaftarkan...">Daftar</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold link-washify">Masuk</a>
    </p>
@endsection
