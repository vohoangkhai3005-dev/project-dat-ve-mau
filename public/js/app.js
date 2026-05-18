/**
 * DatVe.vn - Main application JS
 */
document.addEventListener('DOMContentLoaded', () => {
    // Lazy load hình ảnh
    if ('IntersectionObserver' in window) {
        document.querySelectorAll('img[data-src]').forEach(img => {
            const obs = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.src = e.target.dataset.src;
                        obs.unobserve(e.target);
                    }
                });
            });
            obs.observe(img);
        });
    }

    // Auto-hide flash messages
    document.querySelectorAll('.flash').forEach(el => {
        setTimeout(() => el.style.display = 'none', 5000);
    });
});

// Format số tiền VNĐ
function formatVnd(n) {
    return new Intl.NumberFormat('vi-VN').format(n) + 'đ';
}
