<?php $__env->startSection('title', 'Đăng ký - DatVe.vn'); ?>
<?php $__env->startSection('content'); ?>
<section class="container auth-section">
    <div class="auth-card">
        <h1>Đăng ký tài khoản</h1>
        <p>Tạo tài khoản miễn phí để đặt vé nhanh chóng.</p>
        <form action="<?php echo e(route('register')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <div class="form-field">
                <label>Họ và tên</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required>
            </div>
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
                <label>Số điện thoại</label>
                <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" required>
            </div>
            <div class="form-field">
                <label>Mật khẩu</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <div class="form-field">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required minlength="6">
            </div>
            <button class="btn btn-primary btn-block btn-lg">Đăng ký</button>
        </form>
        <p class="auth-footer">Đã có tài khoản? <a href="<?php echo e(route('login')); ?>">Đăng nhập</a></p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/auth/register.blade.php ENDPATH**/ ?>