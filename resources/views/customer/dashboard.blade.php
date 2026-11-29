@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')
@section('page_title', 'Dashboard')

@section('main')
    <div class="card card-washify p-4">
        <h1 class="h4 mb-2">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-muted mb-3">
            Autentikasi pelanggan berhasil. Dashboard lengkap (pesanan, status, tagihan) dibangun pada Tahap 8.
        </p>
        <div>
            <a href="{{ route('services') }}" class="btn btn-washify"><i class="bi bi-basket me-1"></i> Lihat Daftar Layanan</a>
        </div>
    </div>
@endsection
