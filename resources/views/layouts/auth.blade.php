@extends('layouts.base')

@section('body_class', 'auth-body')

@section('content')
<div class="auth-wrap">
    <aside class="auth-aside d-none d-lg-flex">
        <a href="{{ url('/') }}" class="brand brand-light">
            <span class="brand-icon"><i class="bi bi-droplet-half"></i></span>
            <span class="brand-name">Tugas Akhir Web Laundry</span>
        </a>

        <div>
            <h2 class="auth-aside-title">Kelola laundry jadi lebih rapi, cepat, dan transparan.</h2>
            <ul class="auth-points">
                <li><i class="bi bi-check2-circle"></i> Pantau status cucian secara real-time</li>
                <li><i class="bi bi-check2-circle"></i> Tagihan dan invoice otomatis</li>
                <li><i class="bi bi-check2-circle"></i> Laporan pendapatan siap cetak</li>
            </ul>
        </div>

        <small class="text-white-50">&copy; {{ date('Y') }} Tugas Akhir Web Laundry</small>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <a href="{{ url('/') }}" class="brand d-lg-none mb-4">
                <span class="brand-icon"><i class="bi bi-droplet-half"></i></span>
                <span class="brand-name">Tugas Akhir Web Laundry</span>
            </a>

            @if (session('status'))
                <div class="alert alert-success d-flex align-items-center gap-2 py-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i> <span>{{ session('status') }}</span>
                </div>
            @endif

            @yield('auth_content')
        </div>
    </main>
</div>
@endsection
