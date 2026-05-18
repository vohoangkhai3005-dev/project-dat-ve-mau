<?php $__env->startSection('title', 'DatVe.vn - Đặt vé sự kiện trực tuyến nhanh chóng, tiện lợi'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero">
    <div class="container hero-content">
        <h1>Sự kiện đỉnh cao, <span class="text-gradient">đặt vé chỉ trong giây lát</span></h1>
        <p class="hero-sub">Hơn 5.000 sự kiện đang chờ bạn - concert, sân khấu, thể thao, workshop. AI Chatbot luôn sẵn sàng tư vấn.</p>

        <form action="<?php echo e(route('search')); ?>" method="get" class="hero-search">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input name="q" placeholder="Tìm tên sự kiện, nghệ sĩ...">
            </div>
            <div class="search-field">
                <i class="bi bi-geo-alt"></i>
                <select name="city">
                    <option value="">Toàn quốc</option>
                    <option value="Hà Nội">Hà Nội</option>
                    <option value="TP. Hồ Chí Minh">TP.HCM</option>
                    <option value="Đà Nẵng">Đà Nẵng</option>
                </select>
            </div>
            <div class="search-field">
                <i class="bi bi-calendar3"></i>
                <input type="date" name="date_from">
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Tìm kiếm</button>
        </form>

        <div class="hero-tags">
            <span>Phổ biến:</span>
            <a href="<?php echo e(route('search', ['q' => 'concert'])); ?>">Concert</a>
            <a href="<?php echo e(route('search', ['q' => 'Sơn Tùng'])); ?>">Sơn Tùng M-TP</a>
            <a href="<?php echo e(route('search', ['q' => 'V-League'])); ?>">V-League</a>
        </div>
    </div>
</section>

<section class="container section">
    <div class="section-header">
        <h2>Sự kiện nổi bật <span class="badge-hot">HOT</span></h2>
        <a href="<?php echo e(route('events.index')); ?>" class="link-arrow">Xem tất cả <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="event-grid">
        <?php $__empty_1 = true; $__currentLoopData = $featuredEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('components.event-card', ['event' => $event], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="empty">Chưa có sự kiện nổi bật.</p>
        <?php endif; ?>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <h2>Khám phá theo danh mục</h2>
        <div class="categories-grid">
            <a href="<?php echo e(route('events.category', 'concert')); ?>" class="cat-card cat-concert">
                <i class="bi bi-music-note-beamed"></i>
                <h3>Concert</h3>
                <p>Đêm nhạc đỉnh cao</p>
            </a>
            <a href="<?php echo e(route('events.category', 'theater')); ?>" class="cat-card cat-theater">
                <i class="bi bi-mask"></i>
                <h3>Sân khấu</h3>
                <p>Kịch nghệ, cải lương</p>
            </a>
            <a href="<?php echo e(route('events.category', 'sports')); ?>" class="cat-card cat-sports">
                <i class="bi bi-trophy"></i>
                <h3>Thể thao</h3>
                <p>Bóng đá, bóng rổ</p>
            </a>
            <a href="<?php echo e(route('events.category', 'workshop')); ?>" class="cat-card cat-workshop">
                <i class="bi bi-mortarboard"></i>
                <h3>Workshop</h3>
                <p>Học hỏi & kết nối</p>
            </a>
            <a href="<?php echo e(route('events.category', 'festival')); ?>" class="cat-card cat-festival">
                <i class="bi bi-stars"></i>
                <h3>Festival</h3>
                <p>Lễ hội văn hóa</p>
            </a>
        </div>
    </div>
</section>

<section class="container section">
    <div class="section-header">
        <h2>Sự kiện sắp diễn ra</h2>
        <a href="<?php echo e(route('events.index')); ?>" class="link-arrow">Xem tất cả <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="event-grid">
        <?php $__currentLoopData = $upcomingEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('components.event-card', ['event' => $event], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="ai-feature-section">
    <div class="container ai-feature">
        <div class="ai-feature-text">
            <span class="ai-badge"><i class="bi bi-stars"></i> AI POWERED</span>
            <h2>Trợ lý ảo DatVe - Đặt vé dễ dàng bằng ngôn ngữ tự nhiên</h2>
            <p>Chỉ cần nói "Tôi muốn xem concert ở Hà Nội cuối tuần" - AI sẽ tìm và gợi ý cho bạn ngay lập tức. Tích hợp Claude từ Anthropic, hiểu tiếng Việt tự nhiên.</p>
            <ul class="feature-list">
                <li><i class="bi bi-check-circle-fill"></i> Tìm sự kiện thông minh</li>
                <li><i class="bi bi-check-circle-fill"></i> Tư vấn loại vé phù hợp</li>
                <li><i class="bi bi-check-circle-fill"></i> Hướng dẫn đặt vé từng bước</li>
                <li><i class="bi bi-check-circle-fill"></i> Hỗ trợ 24/7 bằng tiếng Việt</li>
            </ul>
            <button class="btn btn-primary btn-lg" onclick="openChatbot()">
                <i class="bi bi-chat-dots-fill"></i> Trò chuyện ngay
            </button>
        </div>
        <div class="ai-feature-preview">
            <div class="chat-preview">
                <div class="chat-bubble user">Tôi muốn đi xem Sơn Tùng cuối tháng này</div>
                <div class="chat-bubble bot">
                    Tuyệt vời! Sơn Tùng M-TP có Sky Tour 2026 tại SVĐ Mỹ Đình ngày 17/06/2026 lúc 20:00. Giá vé từ <b>800.000đ</b> đến <b>5.000.000đ</b>. Bạn muốn xem chi tiết không?
                </div>
                <div class="chat-bubble user">Cho tôi vé VIP nhé</div>
                <div class="chat-bubble bot typing">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/home.blade.php ENDPATH**/ ?>