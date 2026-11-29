<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('page_title', 'Dashboard'); ?>

<?php $__env->startSection('main'); ?>
    <div class="card card-washify p-4">
        <h1 class="h4 mb-2">Halo, <?php echo e(auth()->user()->name); ?></h1>
        <p class="text-muted mb-0">
            Autentikasi admin berhasil dan Anda berada di dalam layout aplikasi. Menu yang bertanda
            <span class="badge text-bg-secondary">Segera</span> akan aktif seiring tahap pengembangan.
            Dashboard lengkap (statistik, grafik, transaksi terbaru) dibangun pada Tahap 7.
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>