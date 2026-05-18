<?php $__env->startSection('title', $event->title . ' - DatVe.vn'); ?>

<?php $__env->startSection('content'); ?>
<section class="event-hero" <?php if($event->banner): ?> style="background-image: url('<?php echo e(asset('storage/'.$event->banner)); ?>');" <?php endif; ?>>
    <div class="event-hero-overlay">
        <div class="container">
            <span class="event-category-tag"><?php echo e(ucfirst($event->category)); ?></span>
            <h1><?php echo e($event->title); ?></h1>
            <div class="event-hero-meta">
                <span><i class="bi bi-calendar3"></i> <?php echo e($event->start_date->isoFormat('dddd, DD/MM/YYYY • HH:mm')); ?></span>
                <span><i class="bi bi-geo-alt"></i> <?php echo e($event->venue); ?>, <?php echo e($event->city); ?></span>
            </div>
        </div>
    </div>
</section>

<section class="container event-detail">
    <div class="event-main">
        <div class="event-section">
            <h2>Giới thiệu sự kiện</h2>
            <div class="event-description"><?php echo nl2br(e($event->description)); ?></div>
        </div>

        <div class="event-section">
            <h2>Thông tin chi tiết</h2>
            <table class="info-table">
                <tr><th>Thời gian</th><td><?php echo e($event->start_date->format('H:i d/m/Y')); ?> - <?php echo e($event->end_date->format('H:i d/m/Y')); ?></td></tr>
                <tr><th>Địa điểm</th><td><?php echo e($event->venue); ?></td></tr>
                <tr><th>Địa chỉ</th><td><?php echo e($event->address); ?></td></tr>
                <tr><th>Nhà tổ chức</th><td><?php echo e($event->organizer); ?></td></tr>
                <tr><th>Tổng số vé</th><td><?php echo e(number_format($event->total_seats)); ?> vé</td></tr>
                <tr><th>Còn lại</th><td><span class="badge-availability"><?php echo e(number_format($event->available_seats)); ?> vé</span></td></tr>
            </table>
        </div>

        <div class="event-section">
            <h2>Bảng giá vé</h2>
            <div class="ticket-types">
                <?php $__currentLoopData = $event->tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="ticket-type-card" style="--ticket-color: <?php echo e($ticket->color); ?>;">
                        <div class="ticket-type-header">
                            <h3><?php echo e($ticket->name); ?></h3>
                            <span class="ticket-type-badge"><?php echo e($ticket->type); ?></span>
                        </div>
                        <p><?php echo e($ticket->description); ?></p>
                        <div class="ticket-type-footer">
                            <div class="ticket-price"><?php echo e(number_format($ticket->price, 0, ',', '.')); ?>đ</div>
                            <small>Còn <?php echo e($ticket->available()); ?> vé</small>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <aside class="event-sidebar">
        <div class="booking-box">
            <div class="booking-price-range">
                <small>Giá vé từ</small>
                <h2><?php echo e(number_format($event->min_price, 0, ',', '.')); ?>đ</h2>
            </div>

            <?php if($event->isSoldOut()): ?>
                <button class="btn btn-secondary btn-block" disabled>Hết vé</button>
            <?php else: ?>
                <a href="<?php echo e(route('bookings.checkout', $event->slug)); ?>" class="btn btn-primary btn-block btn-lg">
                    <i class="bi bi-ticket-perforated"></i> Đặt vé ngay
                </a>
                <button class="btn btn-outline btn-block" onclick="openChatbot('Tôi muốn đặt vé sự kiện <?php echo e($event->title); ?>')">
                    <i class="bi bi-chat-dots"></i> Hỏi AI tư vấn
                </button>
            <?php endif; ?>

            <ul class="booking-perks">
                <li><i class="bi bi-shield-check"></i> Vé chính hãng 100%</li>
                <li><i class="bi bi-lightning"></i> E-ticket gửi qua email</li>
                <li><i class="bi bi-arrow-repeat"></i> Hủy miễn phí trước 24h</li>
            </ul>
        </div>

        <?php if($relatedEvents->isNotEmpty()): ?>
            <div class="related-events">
                <h3>Có thể bạn quan tâm</h3>
                <?php $__currentLoopData = $relatedEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('events.show', $rel->slug)); ?>" class="related-item">
                        <div class="related-date">
                            <span><?php echo e($rel->start_date->format('d')); ?></span>
                            <small><?php echo e(strtoupper($rel->start_date->isoFormat('MMM'))); ?></small>
                        </div>
                        <div>
                            <h4><?php echo e($rel->title); ?></h4>
                            <small><?php echo e($rel->venue); ?></small>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </aside>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/events/show.blade.php ENDPATH**/ ?>