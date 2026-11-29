<?php $__env->startSection('title', 'Laundry Bersih, Cepat, dan Transparan'); ?>

<?php $__env->startSection('main'); ?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="pill mb-3"><i class="bi bi-stars me-1"></i> Laundry modern untuk keseharian Anda</span>
                <h1 class="hero-title">Cucian bersih, wangi, dan tepat waktu — tanpa ribet.</h1>
                <p class="hero-lead">
                    Serahkan cucian Anda ke Tugas Akhir Web Laundry. Pantau status pengerjaan, lihat tagihan, dan unduh invoice
                    kapan saja langsung dari akun Anda.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('home')); ?>" class="btn btn-washify btn-lg px-4">Buka Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-washify btn-lg px-4">Mulai Sekarang</a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('services')); ?>" class="btn btn-outline-washify btn-lg px-4">Lihat Layanan</a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4 text-muted small">
                    <span><i class="bi bi-check-circle-fill text-cyan me-1"></i> Harga transparan</span>
                    <span><i class="bi bi-check-circle-fill text-cyan me-1"></i> Status real-time</span>
                    <span><i class="bi bi-check-circle-fill text-cyan me-1"></i> Invoice digital</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-card">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <small class="text-muted d-block">Invoice</small>
                            <span class="fw-semibold">INV-20261128-0001</span>
                        </div>
                        <span class="badge badge-soft-primary">Sedang Dicuci</span>
                    </div>

                    <ol class="hero-steps">
                        <li class="done"><span class="dot"><i class="bi bi-check-lg"></i></span><div><strong>Diterima</strong><small>Cucian masuk outlet</small></div></li>
                        <li class="active"><span class="dot"><i class="bi bi-droplet-half"></i></span><div><strong>Sedang Dicuci</strong><small>Proses pencucian</small></div></li>
                        <li><span class="dot"><i class="bi bi-wind"></i></span><div><strong>Sedang Disetrika</strong><small>Dirapikan</small></div></li>
                        <li><span class="dot"><i class="bi bi-bag-check"></i></span><div><strong>Siap Diambil</strong><small>Tinggal diambil</small></div></li>
                    </ol>

                    <div class="d-flex justify-content-between pt-3 mt-2 border-top">
                        <span class="text-muted">Total tagihan</span>
                        <strong>Rp 48.000</strong>
                    </div>
                    <div class="hero-card-note">Contoh tampilan status di akun pelanggan</div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section" id="layanan">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-kicker">Layanan Kami</span>
            <h2>Pilih layanan sesuai kebutuhan</h2>
            <p class="text-muted">Harga jelas per kilogram atau per item, lengkap dengan estimasi waktu pengerjaan.</p>
        </div>

        <?php if($services->isEmpty()): ?>
            <?php echo $__env->make('partials.empty-state', ['icon' => 'bi-basket', 'title' => 'Layanan belum tersedia', 'text' => 'Daftar layanan akan tampil di sini.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <div class="row g-4">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card h-100">
                            <div class="service-icon"><i class="bi <?php echo e($service->icon); ?>"></i></div>
                            <h5><?php echo e($service->service_name); ?></h5>
                            <p class="text-muted"><?php echo e($service->description); ?></p>
                            <div class="service-meta">
                                <div class="service-price"><?php echo e($service->price_formatted); ?><small> / <?php echo e($service->unit === 'kg' ? 'kg' : 'item'); ?></small></div>
                                <span class="service-eta"><i class="bi bi-clock me-1"></i><?php echo e($service->estimate_label); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?php echo e(route('services')); ?>" class="btn btn-outline-washify">Lihat semua layanan <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        <?php endif; ?>
    </div>
</section>


<section class="section section-alt">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-kicker">Keunggulan</span>
            <h2>Kenapa memilih Tugas Akhir Web Laundry?</h2>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = [
                ['bi-shield-check', 'Bersih & Higienis', 'Pemisahan pakaian putih dan berwarna serta deterjen yang aman untuk kulit.'],
                ['bi-alarm', 'Tepat Waktu', 'Estimasi selesai jelas sejak pesanan dibuat, tersedia opsi express 1 hari.'],
                ['bi-phone', 'Pantau Online', 'Lihat perkembangan cucian dari dashboard pelanggan kapan saja.'],
                ['bi-receipt-cutoff', 'Harga Transparan', 'Total dihitung otomatis dan invoice dapat dicetak sebagai bukti transaksi.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="feature-card h-100">
                        <div class="feature-icon"><i class="bi <?php echo e($icon); ?>"></i></div>
                        <h6><?php echo e($title); ?></h6>
                        <p class="text-muted mb-0"><?php echo e($text); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="section">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-kicker">Cara Kerja</span>
            <h2>Empat langkah mudah</h2>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = [
                ['Daftar & Pesan', 'Buat akun pelanggan, lalu pilih layanan yang Anda butuhkan.'],
                ['Serahkan Cucian', 'Antar cucian ke outlet. Admin menimbang dan mencatat pesanan Anda.'],
                ['Kami Proses', 'Cucian dicuci, disetrika, dan statusnya terus diperbarui.'],
                ['Ambil & Bayar', 'Ambil cucian saat siap. Bayar tunai atau transfer, invoice tersedia.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="step-card h-100">
                        <span class="step-number"><?php echo e($i + 1); ?></span>
                        <h6><?php echo e($title); ?></h6>
                        <p class="text-muted mb-0"><?php echo e($text); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="pb-5">
    <div class="container">
        <div class="cta-banner">
            <div>
                <h3 class="mb-1">Siap cucian lebih rapi?</h3>
                <p class="mb-0 text-white-50">Daftar gratis dan pantau cucian Anda dari mana saja.</p>
            </div>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('home')); ?>" class="btn btn-light btn-lg px-4 fw-semibold">Buka Dashboard</a>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg px-4 fw-semibold">Daftar Sekarang</a>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/public/home.blade.php ENDPATH**/ ?>