<?php $__env->startSection('title', 'Tất cả sự kiện - DatVe.vn'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-header">
    <div class="container">
        <h1><?php if(isset($category)): ?> <?php echo e(ucfirst($category)); ?> <?php else: ?> Tất cả sự kiện <?php endif; ?></h1>
        <p><?php echo e($events->total()); ?> sự kiện đang mở đặt vé</p>
    </div>
</section>

<section class="container section">
    <div class="event-grid">
        <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('components.event-card', ['event' => $event], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="empty">Hiện chưa có sự kiện nào.</p>
        <?php endif; ?>
    </div>
    <div class="pagination-wrap"><?php echo e($events->links()); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/events/index.blade.php ENDPATH**/ ?>