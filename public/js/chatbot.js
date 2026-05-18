/**
 * DatVe AI Chatbot - Client-side controller
 * Tích hợp với ChatbotController qua AJAX
 */
let chatbotSession = null;

function toggleChatbot() {
    const panel = document.getElementById('chatbot-panel');
    panel.classList.toggle('active');
    if (panel.classList.contains('active')) {
        document.getElementById('chatbot-input').focus();
    }
}

function openChatbot(message = null) {
    const panel = document.getElementById('chatbot-panel');
    panel.classList.add('active');
    if (message) {
        document.getElementById('chatbot-input').value = message;
        setTimeout(() => sendChatMessage(new Event('submit')), 300);
    } else {
        document.getElementById('chatbot-input').focus();
    }
}

function resetChatbot() {
    if (!confirm('Bắt đầu hội thoại mới?')) return;
    fetch((window.APP_BASE || '') + '/chatbot/reset', { method: 'POST', headers: getHeaders() });
    chatbotSession = null;
    document.getElementById('chatbot-messages').innerHTML = `
        <div class="chat-msg bot">
            <div class="chat-avatar"><i class="bi bi-robot"></i></div>
            <div class="chat-content">Xin chào! Mình có thể giúp gì cho bạn?</div>
        </div>`;
}

function sendQuickMessage(text) {
    document.getElementById('chatbot-input').value = text;
    sendChatMessage(new Event('submit'));
}

async function sendChatMessage(e) {
    e.preventDefault();
    const input = document.getElementById('chatbot-input');
    const text = input.value.trim();
    if (!text) return;

    appendMessage('user', text);
    input.value = '';
    const typingId = appendTyping();

    try {
        const res = await fetch((window.APP_BASE || '') + '/chatbot/send', {
            method: 'POST',
            headers: getHeaders(),
            body: JSON.stringify({ message: text, session_id: chatbotSession })
        });
        const data = await res.json();
        chatbotSession = data.session_id;
        removeTyping(typingId);
        appendMessage('bot', data.reply, data.events);
        updateSuggestions(data.suggestions || []);
    } catch (err) {
        removeTyping(typingId);
        appendMessage('bot', 'Xin lỗi, đã có lỗi kết nối. Vui lòng thử lại sau.');
    }
}

function appendMessage(role, text, events = []) {
    const box = document.getElementById('chatbot-messages');
    const div = document.createElement('div');
    div.className = `chat-msg ${role}`;
    const icon = role === 'user' ? 'bi-person-fill' : 'bi-robot';

    let content = `<div class="chat-content">${escapeHtml(text).replace(/\n/g, '<br>')}`;

    if (events.length) {
        content += '<div class="chat-event-list">';
        events.forEach(ev => {
            content += `<a href="${window.APP_BASE || ''}/events/${ev.slug}" class="chat-event-mini">
                <strong>${escapeHtml(ev.title)}</strong>
                <small>${ev.date} • ${escapeHtml(ev.venue)}</small>
                <span>${ev.price}</span>
            </a>`;
        });
        content += '</div>';
    }
    content += '</div>';

    div.innerHTML = `<div class="chat-avatar"><i class="bi ${icon}"></i></div>${content}`;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
}

function appendTyping() {
    const box = document.getElementById('chatbot-messages');
    const id = 'typing-' + Date.now();
    const div = document.createElement('div');
    div.className = 'chat-msg bot';
    div.id = id;
    div.innerHTML = `<div class="chat-avatar"><i class="bi bi-robot"></i></div>
        <div class="chat-content"><div class="chat-bubble typing"><span></span><span></span><span></span></div></div>`;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    return id;
}

function removeTyping(id) {
    document.getElementById(id)?.remove();
}

function updateSuggestions(suggestions) {
    const box = document.getElementById('chatbot-suggestions');
    if (!suggestions.length) return;
    box.innerHTML = suggestions.map(s =>
        `<button onclick="sendQuickMessage('${s.replace(/'/g, "\\'")}')">${escapeHtml(s)}</button>`
    ).join('');
}

function getHeaders() {
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
        'X-Requested-With': 'XMLHttpRequest'
    };
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
