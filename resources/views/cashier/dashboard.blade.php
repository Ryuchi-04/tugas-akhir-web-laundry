@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Kasir')

@section('main')
    <section class="card card-washify p-4 p-lg-5" aria-labelledby="cashier-dashboard-title">
        <div class="d-flex align-items-center gap-3 mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary flex-shrink-0" style="width: 3rem; height: 3rem;">
                <i class="bi bi-person-workspace fs-5"></i>
            </span>
            <div>
                <h1 class="h4 mb-1" id="cashier-dashboard-title">Halo, {{ $cashier->name }}</h1>
                <span class="badge text-bg-primary">Kasir</span>
            </div>
        </div>
        <p class="text-muted mb-0">Anda masuk melalui dashboard Kasir. Akses area Admin dan Pelanggan tidak tersedia untuk akun ini.</p>
    </section>
@endsection
