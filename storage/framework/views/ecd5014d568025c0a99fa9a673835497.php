<?php $__env->startSection('body_class', 'app-body'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $authUser = auth()->user();
    $profileRoute = $authUser->isAdmin() ? 'admin.profile' : 'customer.profile';
?>

<div class="app-shell">
    
    <aside class="sidebar sidebar-fixed d-none d-lg-flex">
        <?php echo $__env->make('partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </aside>

    
    <div class="offcanvas offcanvas-start sidebar-offcanvas d-lg-none" tabindex="-1" id="mobileSidebar" aria-label="Menu navigasi">
        <div class="sidebar h-100">
            <?php echo $__env->make('partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>

    <div class="app-main">
        <header class="topbar">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="topbar-title"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></div>

            <div class="dropdown ms-auto">
                <button class="btn btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar avatar-sm"><?php echo e(strtoupper(mb_substr($authUser->name, 0, 1))); ?></span>
                    <span class="d-none d-sm-inline"><?php echo e($authUser->name); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><h6 class="dropdown-header"><?php echo e($authUser->email); ?></h6></li>
                    <?php if(Route::has($profileRoute)): ?>
                        <li><a class="dropdown-item" href="<?php echo e(route($profileRoute)); ?>"><i class="bi bi-person me-2"></i>Profil</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('landing')); ?>"><i class="bi bi-house-door me-2"></i>Beranda Situs</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="<?php echo e(route('logout')); ?>"
                              data-confirm="Anda akan keluar dari akun ini." data-confirm-title="Keluar dari Tugas Akhir Web Laundry?" data-confirm-ok="Ya, keluar">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="app-content">
            <?php echo $__env->yieldContent('main'); ?>
        </main>
    </div>
</div>

<?php echo $__env->make('partials.toast', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('partials.confirm-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/layouts/app.blade.php ENDPATH**/ ?>