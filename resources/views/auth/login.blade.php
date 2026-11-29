@extends('layouts.auth')

@section('title', 'Masuk')

@section('auth_content')
    <h1 class="auth-title">Selamat datang kembali</h1>
    <p class="text-muted mb-4">Masuk untuk mengelola atau memantau pesanan laundry Anda.</p>

    <form method="POST" action="{{ route('login.attempt') }}" data-loading novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" autocomplete="email" autofocus required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-lg has-validation">
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password" autocomplete="current-password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" tabindex="-1" aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-washify btn-lg w-100" data-loading-text="Memproses...">Masuk</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold link-washify">Daftar sebagai pelanggan</a>
    </p>

    <div class="demo-box mt-4">
        <div class="fw-semibold mb-1"><i class="bi bi-info-circle"></i> Akun demo</div>
        <div>Admin: <code>admin@laundry.test</code></div>
        <div>Pelanggan: <code>budi@laundry.test</code></div>
        <div>Password: <code>password</code></div>
    </div>
@endsection
