<?php
    $authUser = auth()->user();

    // [label, ikon, nama route, pola route aktif]
    $menu = $authUser->isAdmin()
        ? [
            ['Dashboard', 'bi-grid-1x2', 'admin.dashboard', 'admin.dashboard'],
            ['Pelanggan', 'bi-people', 'admin.customers.index', 'admin.customers.*'],
            ['Layanan', 'bi-basket', 'admin.services.index', 'admin.services.*'],
            ['Pesanan', 'bi-receipt', 'admin.orders.index', 'admin.orders.*'],
            ['Pembayaran', 'bi-credit-card', 'admin.payments.index', 'admin.payments.*'],
            ['Laporan', 'bi-bar-chart-line', 'admin.reports.index', 'admin.reports.*'],
            ['Profil', 'bi-person-gear', 'admin.profile', 'admin.profile*'],
        ]
        : [
            ['Dashboard', 'bi-grid-1x2', 'customer.dashboard', 'customer.dashboard'],
            ['Pesanan Saya', 'bi-bag', 'customer.orders.index', 'customer.orders.*'],
            ['Riwayat Transaksi', 'bi-clock-history', 'customer.history', 'customer.history'],
            ['Daftar Layanan', 'bi-basket', 'services', 'services'],
            ['Profil', 'bi-person-gear', 'customer.profile', 'customer.profile*'],
        ];
?>

<div class="sidebar-brand">
    <a href="<?php echo e(route('landing')); ?>" class="brand brand-light">
        <span class="brand-icon"><i class="bi bi-droplet-half"></i></span>
        <span class="brand-name">Tugas Akhir Web Laundry</span>
    </a>
</div>

<nav class="sidebar-nav">
    <div class="sidebar-label">Menu</div>
    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $icon, $routeName, $activePattern]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(Route::has($routeName)): ?>
            <a href="<?php echo e(route($routeName)); ?>" class="sidebar-link <?php echo e(request()->routeIs($activePattern) ? 'active' : ''); ?>">
                <i class="bi <?php echo e($icon); ?>"></i><span><?php echo e($label); ?></span>
            </a>
        <?php else: ?>
            <span class="sidebar-link disabled" title="Tersedia di tahap pengembangan berikutnya">
                <i class="bi <?php echo e($icon); ?>"></i><span><?php echo e($label); ?></span><small class="soon">Segera</small>
            </span>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="sidebar-label mt-3">Lainnya</div>
    <a href="<?php echo e(route('landing')); ?>" class="sidebar-link"><i class="bi bi-house-door"></i><span>Beranda Situs</span></a>
</nav>

<div class="sidebar-user">
    <span class="avatar"><?php echo e(strtoupper(mb_substr($authUser->name, 0, 1))); ?></span>
    <div class="min-w-0">
        <div class="sidebar-user-name text-truncate"><?php echo e($authUser->name); ?></div>
        <small class="text-white-50"><?php echo e($authUser->isAdmin() ? 'Administrator' : 'Pelanggan'); ?></small>
    </div>
</div>
<?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>