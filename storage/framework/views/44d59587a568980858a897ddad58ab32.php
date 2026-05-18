<article class="event-card">
    <a href="<?php echo e(route('events.show', $event->slug)); ?>" class="event-card-image">
        <?php if($event->image): ?>
            <img src="<?php echo e(asset('storage/'.$event->image)); ?>" alt="<?php echo e($event->title); ?>">
        <?php else: ?>
            <div class="event-placeholder" style="background: linear-gradient(135deg, #6366f1, #ec4899);">
                <i class="bi bi-music-note-beamed"></i>
            </div>
        <?php endif; ?>
        <?php if($event->is_featured): ?>
            <span class="event-badge"><i class="bi bi-star-fill"></i> Nổi bật</span>
        <?php endif; ?>
        <div class="event-date-badge">
            <span class="day"><?php echo e($event->start_date->format('d')); ?></span>
            <span class="month"><?php echo e(strtoupper($event->start_date->isoFormat('MMM'))); ?></span>
        </div>
    </a>
    <div class="event-card-body">
        <span class="event-category"><?php echo e(ucfirst($event->category)); ?></span>
        <h3><a href="<?php echo e(route('events.show', $event->slug)); ?>"><?php echo e($event->title); ?></a></h3>
        <p class="event-meta">
            <i class="bi bi-geo-alt"></i> <?php echo e($event->venue); ?>, <?php echo e($event->city); ?>

        </p>
        <p class="event-meta">
            <i class="bi bi-clock"></i> <?php echo e($event->start_date->format('H:i - d/m/Y')); ?>

        </p>
        <div class="event-card-footer">
            <div>
                <small>Từ</small>
                <div class="event-price"><?php echo e(number_format($event->min_price, 0, ',', '.')); ?>đ</div>
            </div>
            <a href="<?php echo e(route('events.show', $event->slug)); ?>" class="btn btn-primary btn-sm">Đặt vé</a>
        </div>
    </div>
</article>
<?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/components/event-card.blade.php ENDPATH**/ ?>