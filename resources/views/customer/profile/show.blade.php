@extends('layouts.app')

@section('title', 'Profil Pelanggan')
@section('page_title', 'Profil Pelanggan')

@section('main')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 mb-1">Profil Pelanggan</h1>
            <p class="text-muted mb-0">Informasi akun dan kontak Anda.</p>
        </div>
        <a href="{{ route('customer.profile.edit') }}" class="btn btn-washify">
            <i class="bi bi-pencil-square me-1"></i> Edit Profil
        </a>
    </div>

    <div class="card card-washify p-4 p-lg-5">
        <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3 gap-lg-4">
            <div
                class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 80px; height: 80px; font-size: 1.75rem;"
                aria-label="Avatar inisial {{ $user->name }}"
            >
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div class="w-100">
                <h2 class="h5 text-center text-sm-start mb-3">{{ $user->name }}</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">Nama lengkap</dt>
                    <dd class="col-sm-8">{{ $user->name }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Email</dt>
                    <dd class="col-sm-8">{{ $user->email }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Nomor telepon</dt>
                    <dd class="col-sm-8">{{ $user->phone ?: 'Belum diisi' }}</dd>

                    <dt class="col-sm-4 text-muted fw-normal">Alamat</dt>
                    <dd class="col-sm-8">{{ $user->address ?: 'Belum diisi' }}</dd>
                </dl>
            </div>
        </div>
    </div>
@endsection
