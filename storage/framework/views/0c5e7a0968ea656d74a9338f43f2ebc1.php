<?php $__env->startSection('title', 'Masuk'); ?>

<?php $__env->startSection('auth_content'); ?>
    <h1 class="auth-title">Selamat datang kembali</h1>
    <p class="text-muted mb-4">Masuk untuk mengelola atau memantau pesanan laundry Anda.</p>

    <form method="POST" action="<?php echo e(route('login.attempt')); ?>" data-loading novalidate>
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                   class="form-control form-control-lg <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   placeholder="nama@email.com" autocomplete="email" autofocus required>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-lg has-validation">
                <input type="password" id="password" name="password"
                       class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       placeholder="Masukkan password" autocomplete="current-password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" tabindex="-1" aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-washify btn-lg w-100" data-loading-text="Memproses...">Masuk</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="fw-semibold link-washify">Daftar sebagai pelanggan</a>
    </p>

    <div class="demo-box mt-4">
        <div class="fw-semibold mb-1"><i class="bi bi-info-circle"></i> Akun demo</div>
        <div>Admin: <code>admin@laundry.test</code></div>
        <div>Pelanggan: <code>budi@laundry.test</code></div>
        <div>Password: <code>password</code></div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\tugas-akhir-web-laundry\resources\views/auth/login.blade.php ENDPATH**/ ?>