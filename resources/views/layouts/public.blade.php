@extends('layouts.base')

@section('body_class', 'public-body')

@section('content')
<nav class="navbar navbar-expand-lg navbar-public sticky-top">
    <div class="container">
        <a href="{{ route('landing') }}" class="brand">
            <span class="brand-icon"><i class="bi bi-droplet-half"></i></span>
            <span class="brand-name">Tugas Akhir Web Laundry</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Buka menu">
            <i class="bi bi-list fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav mx-lg-auto mb-3 mb-lg-0 gap-lg-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}" href="{{ route('landing') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#kontak">Kontak</a></li>
            </ul>

            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('home') }}" class="btn btn-washify"><i class="bi bi-grid-1x2 me-1"></i> Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-washify">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-washify">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('main')

<footer class="footer-public" id="kontak">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-lg-4">
                <a href="{{ route('landing') }}" class="brand brand-light mb-3">
                    <span class="brand-icon"><i class="bi bi-droplet-half"></i></span>
                    <span class="brand-name">Tugas Akhir Web Laundry</span>
                </a>
                <p class="text-white-50 mb-0">Layanan laundry modern dengan pemantauan status online, tagihan transparan, dan hasil yang selalu rapi.</p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h6 class="text-white mb-3">Navigasi</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('landing') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('services') }}">Layanan</a></li>
                    <li><a href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
            <div class="col-lg-5">
                <h6 class="text-white mb-3">Hubungi Kami</h6>
                <ul class="list-unstyled footer-contact">
                    <li><i class="bi bi-geo-alt"></i> {{ config('washify.address') }}</li>
                    <li><i class="bi bi-telephone"></i> {{ config('washify.phone') }}</li>
                    <li><i class="bi bi-envelope"></i> {{ config('washify.email') }}</li>
                    <li><i class="bi bi-clock"></i> {{ config('washify.hours') }}</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom py-3 text-center text-white-50 small">
            &copy; {{ date('Y') }} Tugas Akhir Web Laundry. Proyek Tugas Akhir Web 2.
        </div>
    </div>
</footer>

@include('partials.toast')
@endsection
