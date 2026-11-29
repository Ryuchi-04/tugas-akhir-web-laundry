<?php $__env->startSection('title', 'Daftar Layanan'); ?>

<?php $__env->startSection('main'); ?>
<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Layanan</span>
        <h1>Daftar layanan &amp; harga</h1>
        <p class="text-muted mb-0">Harga per kilogram atau per item. Estimasi dihitung sejak cucian diterima.</p>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <?php if($services->isEmpty()): ?>
            <?php echo $__env->make('partials.empty-state', ['icon' => 'bi-basket', 'title' => 'Layanan belum tersedia', 'text' => 'Silakan kembali lagi nanti.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php else: ?>
            <div class="row g-4">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card h-100">
                            <div class="service-icon"><i class="bi <?php echo e($service->icon); ?>"></i></div>
                            <h5><?php echo e($service->service_name); ?></h5>
                            <p class="text-muted"><?php echo e($service->description); ?></p>
                            <ul class="service-facts">
                                <li><i class="bi bi-tag"></i> Satuan: <?php echo e($service->unit_label); ?></li>
                                <li><i class="bi bi-clock"></i> Estimasi: <?php echo e($service->estimate_label); ?></li>
                            </ul>
                            <div class="service-meta">
                                <div class="service-price"><?php echo e($service->price_formatted); ?><small> / <?php echo e($service->unit === 'kg' ? 'kg' : 'item'); ?></small></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="card card-washify mt-5 d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-washify mb-0">
                        <thead>
                            <tr><th>Layanan</th><th>Satuan</th><th>Estimasi</th><th class="text-end">Harga</th></tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo e($service->service_name); ?></td>
                                    <td><?php echo e($service->unit_label); ?></td>
                                    <td><?php echo e($service->estimate_label); ?></td>
                                    <td class="text-end"><?php echo e($service->price_formatted); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="cta-banner mt-5">
            <div>
                <h3 class="mb-1">Ingin memesan?</h3>
                <p class="mb-0 text-white-50">Daftar akun, lalu serahkan cucian Anda ke outlet kami.</p>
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

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/public/services.blade.php ENDPATH**/ ?>