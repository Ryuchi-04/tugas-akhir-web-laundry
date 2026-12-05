@extends('layouts.app')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Admin')

@section('main')
    <div class="mb-4">
        <h1 class="h4 mb-1">Profil Admin</h1>
        <p class="text-muted mb-0">Kelola informasi akun dan keamanan administrator.</p>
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

    <section class="card card-washify p-3 p-lg-4 mb-4" aria-labelledby="admin-account-title">
        <div class="d-flex align-items-center gap-3">
            <span
                class="rounded-circle bg-primary-subtle text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 3.5rem; height: 3.5rem; font-size: 1.4rem;"
                aria-hidden="true"
            >
                {{ strtoupper(mb_substr($admin->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <h2 class="h5 mb-1 text-break" id="admin-account-title">{{ $admin->name }}</h2>
                <div class="text-muted text-break">{{ $admin->email }}</div>
                <span class="badge text-bg-primary mt-2">Administrator</span>
            </div>
        </div>
    </section>

    <div class="row g-3">
        <div class="col-12 col-xl-6">
            <section class="card card-washify p-3 p-lg-4 h-100" aria-labelledby="profile-information-title">
                <h2 class="h5 mb-1" id="profile-information-title">Informasi Profil</h2>
                <p class="text-muted small mb-4">Perbarui nama dan email akun administrator Anda.</p>

                <form method="POST" action="{{ route('admin.profile.update') }}" data-loading>
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $admin->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            autocomplete="name"
                            maxlength="100"
                            required
                        >
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $admin->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            autocomplete="email"
                            maxlength="255"
                            required
                        >
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-washify" data-loading-text="Menyimpan...">
                        <i class="bi bi-check2 me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </section>
        </div>

        <div class="col-12 col-xl-6">
            <section class="card card-washify p-3 p-lg-4 h-100" aria-labelledby="change-password-title">
                <h2 class="h5 mb-1" id="change-password-title">Ubah Password</h2>
                <p class="text-muted small mb-4">Verifikasi password saat ini sebelum membuat password baru.</p>

                <form method="POST" action="{{ route('admin.profile.password.update') }}" data-loading>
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
            </section>
        </div>
    </div>
@endsection
