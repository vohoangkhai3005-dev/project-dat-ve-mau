<?php $__env->startSection('title', 'Đăng nhập - DatVe.vn'); ?>
<?php $__env->startSection('content'); ?>
<section class="container auth-section">
    <div class="auth-card">
        <h1>Đăng nhập</h1>
        <p>Chào mừng bạn quay trở lại DatVe!</p>
        <form action="<?php echo e(route('login')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <div class="form-field">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-field">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
            </div>
            <label class="checkbox-row">
                <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
            </label>
            <button class="btn btn-primary btn-block btn-lg">Đăng nhập</button>
        </form>
        <p class="auth-footer">Chưa có tài khoản? <a href="<?php echo e(route('register')); ?>">Đăng ký ngay</a></p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/auth/login.blade.php ENDPATH**/ ?>