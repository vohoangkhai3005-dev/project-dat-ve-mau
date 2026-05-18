<div id="chatbot-widget" class="chatbot-widget">
    <button id="chatbot-toggle" class="chatbot-toggle" onclick="toggleChatbot()" aria-label="Mở chatbot">
        <i class="bi bi-chat-dots-fill"></i>
        <span class="chatbot-pulse"></span>
    </button>

    <div id="chatbot-panel" class="chatbot-panel">
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar"><i class="bi bi-robot"></i></div>
                <div>
                    <h4>DatVe Assistant</h4>
                    <small><span class="status-dot"></span> Trực tuyến • AI by Claude</small>
                </div>
            </div>
            <div class="chatbot-header-actions">
                <button onclick="resetChatbot()" title="Hội thoại mới"><i class="bi bi-arrow-counterclockwise"></i></button>
                <button onclick="toggleChatbot()" title="Đóng"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>

        <div id="chatbot-messages" class="chatbot-messages">
            <div class="chat-msg bot">
                <div class="chat-avatar"><i class="bi bi-robot"></i></div>
                <div class="chat-content">
                    <p>Xin chào! Mình là <b>DatVe Assistant</b>. Mình có thể giúp bạn:</p>
                    <ul>
                        <li>Tìm sự kiện phù hợp</li>
                        <li>Tư vấn loại vé</li>
                        <li>Hướng dẫn đặt vé & thanh toán</li>
                    </ul>
                    <p>Bạn cần hỗ trợ gì hôm nay?</p>
                </div>
            </div>
        </div>

        <div id="chatbot-suggestions" class="chatbot-suggestions">
            <button onclick="sendQuickMessage('Có sự kiện gì hot tuần này?')">Sự kiện hot tuần này</button>
            <button onclick="sendQuickMessage('Concert ở Hà Nội tháng tới?')">Concert ở Hà Nội</button>
            <button onclick="sendQuickMessage('Hướng dẫn đặt vé')">Cách đặt vé</button>
        </div>

        <form id="chatbot-form" class="chatbot-form" onsubmit="sendChatMessage(event)">
            <input type="text" id="chatbot-input" placeholder="Nhập tin nhắn..." autocomplete="off" required>
            <button type="submit"><i class="bi bi-send-fill"></i></button>
        </form>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Project-dat-ve\resources\views/components/chatbot-widget.blade.php ENDPATH**/ ?>