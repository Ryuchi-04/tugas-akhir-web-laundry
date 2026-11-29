@extends('layouts.public')

@section('title', 'Daftar Layanan')

@section('main')
<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Layanan</span>
        <h1>Daftar layanan &amp; harga</h1>
        <p class="text-muted mb-0">Harga per kilogram atau per item. Estimasi dihitung sejak cucian diterima.</p>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        @if ($services->isEmpty())
            @include('partials.empty-state', ['icon' => 'bi-basket', 'title' => 'Layanan belum tersedia', 'text' => 'Silakan kembali lagi nanti.'])
        @else
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card h-100">
                            <div class="service-icon"><i class="bi {{ $service->icon }}"></i></div>
                            <h5>{{ $service->service_name }}</h5>
                            <p class="text-muted">{{ $service->description }}</p>
                            <ul class="service-facts">
                                <li><i class="bi bi-tag"></i> Satuan: {{ $service->unit_label }}</li>
                                <li><i class="bi bi-clock"></i> Estimasi: {{ $service->estimate_label }}</li>
                            </ul>
                            <div class="service-meta">
                                <div class="service-price">{{ $service->price_formatted }}<small> / {{ $service->unit === 'kg' ? 'kg' : 'item' }}</small></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card card-washify mt-5 d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-washify mb-0">
                        <thead>
                            <tr><th>Layanan</th><th>Satuan</th><th>Estimasi</th><th class="text-end">Harga</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                                <tr>
                                    <td class="fw-semibold">{{ $service->service_name }}</td>
                                    <td>{{ $service->unit_label }}</td>
                                    <td>{{ $service->estimate_label }}</td>
                                    <td class="text-end">{{ $service->price_formatted }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="cta-banner mt-5">
            <div>
                <h3 class="mb-1">Ingin memesan?</h3>
                <p class="mb-0 text-white-50">Daftar akun, lalu serahkan cucian Anda ke outlet kami.</p>
            </div>
            @auth
                <a href="{{ route('home') }}" class="btn btn-light btn-lg px-4 fw-semibold">Buka Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-semibold">Daftar Sekarang</a>
            @endauth
        </div>
    </div>
</section>
@endsection
