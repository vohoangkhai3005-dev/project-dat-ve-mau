<?php $__env->startSection('title', 'Vé của tôi'); ?>

<?php $__env->startSection('content'); ?>
<section class="container section">
    <h1>Vé của tôi</h1>

    <?php if($bookings->isEmpty()): ?>
        <p class="empty">Bạn chưa đặt vé nào. <a href="<?php echo e(route('events.index')); ?>">Khám phá sự kiện</a></p>
    <?php else: ?>
        <div class="my-tickets-list">
            <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="my-ticket-card">
                    <div class="my-ticket-event">
                        <h3><?php echo e($booking->event->title); ?></h3>
                        <p><i class="bi bi-calendar"></i> <?php echo e($booking->event->start_date->format('H:i d/m/Y')); ?></p>
                        <p><i class="bi bi-geo-alt"></i> <?php echo e($booking->event->venue); ?></p>
                    </div>
                    <div class="my-ticket-info">
                        <small>Mã đặt vé</small>
                        <strong><?php echo e($booking->code); ?></strong>
                        <span class="status-badge status-<?php echo e($booking->status); ?>"><?php echo e(strtoupper($booking->status)); ?></span>
                        <div class="my-ticket-price"><?php echo e(number_format($booking->total_amount, 0, ',', '.')); ?>đ</div>
                    </div>
                    <div class="my-ticket-actions">
                        <a href="<?php echo e(route('bookings.confirmation', $booking->code)); ?>" class="btn btn-outline btn-sm">Chi tiết</a>
                        <?php if($booking->canCancel()): ?>
                            <form action="<?php echo e(route('bookings.cancel', $booking->id)); ?>" method="post" onsubmit="return confirm('Hủy vé này?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('delete'); ?>
                                <button class="btn btn-ghost btn-sm">Hủy vé</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php echo e($bookings->links()); ?>

    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/bookings/my-tickets.blade.php ENDPATH**/ ?>