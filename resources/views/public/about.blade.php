@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('main')
<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Tentang Kami</span>
        <h1>Mengurus cucian jadi urusan kami</h1>
        <p class="text-muted mb-0">Tugas Akhir Web Laundry hadir untuk membuat laundry lebih mudah dipantau, jelas biayanya, dan selalu rapi hasilnya.</p>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <h3 class="mb-3">Siapa kami</h3>
                <p class="text-muted">
                    Tugas Akhir Web Laundry adalah usaha laundry yang dikelola dengan sistem digital. Setiap pesanan tercatat lengkap,
                    mulai dari data pelanggan, layanan yang dipilih, berat atau jumlah barang, hingga status pengerjaan dan pembayaran.
                </p>
                <p class="text-muted mb-0">
                    Dengan pencatatan yang rapi, pelanggan tidak perlu lagi bertanya "cucian saya sudah sampai mana?"
                    karena perkembangannya dapat dilihat langsung dari akun masing-masing.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    @foreach ([
                        ['bi-people', 'Pelanggan', 'Data tercatat rapi'],
                        ['bi-basket', 'Layanan', 'Harga & estimasi jelas'],
                        ['bi-activity', 'Status', '7 tahap pengerjaan'],
                        ['bi-receipt', 'Invoice', 'Dapat dicetak'],
                    ] as [$icon, $title, $text])
                        <div class="col-6">
                            <div class="feature-card h-100 text-center">
                                <div class="feature-icon mx-auto"><i class="bi {{ $icon }}"></i></div>
                                <h6 class="mb-1">{{ $title }}</h6>
                                <small class="text-muted">{{ $text }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="vm-card h-100">
                    <div class="feature-icon mb-3"><i class="bi bi-eye"></i></div>
                    <h4>Visi</h4>
                    <p class="text-muted mb-0">Menjadi layanan laundry pilihan yang dikenal bersih, tepat waktu, dan transparan bagi seluruh pelanggan.</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="vm-card h-100">
                    <div class="feature-icon mb-3"><i class="bi bi-bullseye"></i></div>
                    <h4>Misi</h4>
                    <ul class="vm-list text-muted mb-0">
                        <li>Menjaga kualitas cucian dengan proses yang higienis dan terstandar.</li>
                        <li>Memberikan estimasi waktu dan harga yang jelas sejak awal pesanan.</li>
                        <li>Memanfaatkan sistem digital agar pelanggan dapat memantau status cucian.</li>
                        <li>Melayani dengan ramah, cepat, dan bertanggung jawab.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-kicker">Informasi Pelayanan</span>
            <h2>Yang perlu Anda ketahui</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-clock"></i></div>
                    <h6>Jam Operasional</h6>
                    <p class="text-muted mb-0">{{ config('washify.hours') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-geo-alt"></i></div>
                    <h6>Lokasi Outlet</h6>
                    <p class="text-muted mb-0">{{ config('washify.address') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <div class="feature-icon"><i class="bi bi-wallet2"></i></div>
                    <h6>Metode Pembayaran</h6>
                    <p class="text-muted mb-0">Tunai di outlet atau transfer bank dengan unggah bukti pembayaran.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
