<?php
    // Pesan flash session -> tipe toast Bootstrap
    $toastTypes = ['success' => 'success', 'status' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
    $toasts = [];
    foreach ($toastTypes as $key => $type) {
        if (session()->has($key)) {
            $toasts[] = ['type' => $type, 'message' => session($key)];
        }
    }
?>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <?php $__currentLoopData = $toasts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $toast): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="toast align-items-center text-bg-<?php echo e($toast['type']); ?> border-0" role="alert" aria-live="assertive" aria-atomic="true" data-autoshow>
            <div class="d-flex">
                <div class="toast-body"><?php echo e($toast['message']); ?></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/partials/toast.blade.php ENDPATH**/ ?>