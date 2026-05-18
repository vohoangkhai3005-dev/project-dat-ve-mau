@extends('layouts.app')

@section('title', 'Đặt vé - ' . $event->title)

@section('content')
<section class="container section">
    <div class="checkout-grid">
        <form action="{{ route('bookings.store') }}" method="post" class="checkout-form" id="bookingForm">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <div class="checkout-step">
                <h2><span class="step-num">1</span> Chọn loại vé</h2>
                <div class="ticket-select-list">
                    @foreach($event->tickets as $ticket)
                        <div class="ticket-select-row">
                            <div>
                                <strong>{{ $ticket->name }}</strong>
                                <small>{{ $ticket->description }}</small>
                                <div class="ticket-price">{{ number_format($ticket->price, 0, ',', '.') }}đ</div>
                            </div>
                            <div class="qty-control">
                                <input type="hidden" name="tickets[{{ $loop->index }}][ticket_id]" value="{{ $ticket->id }}">
                                <button type="button" onclick="changeQty(this, -1)">−</button>
                                <input type="number" name="tickets[{{ $loop->index }}][quantity]" value="0" min="0" max="10"
                                       data-price="{{ $ticket->price }}" onchange="updateTotal()">
                                <button type="button" onclick="changeQty(this, 1)">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="checkout-step">
                <h2><span class="step-num">2</span> Thông tin liên hệ</h2>
                <div class="form-row">
                    <div class="form-field">
                        <label>Họ tên *</label>
                        <input type="text" name="customer_name" value="{{ auth()->user()->name }}" required>
                    </div>
                    <div class="form-field">
                        <label>Email *</label>
                        <input type="email" name="customer_email" value="{{ auth()->user()->email }}" required>
                    </div>
                    <div class="form-field">
                        <label>Số điện thoại *</label>
                        <input type="tel" name="customer_phone" value="{{ auth()->user()->phone }}" required>
                    </div>
                </div>
                <div class="form-field">
                    <label>Ghi chú</label>
                    <textarea name="note" rows="3" placeholder="Yêu cầu thêm (nếu có)"></textarea>
                </div>
            </div>

            <div class="checkout-step">
                <h2><span class="step-num">3</span> Phương thức thanh toán</h2>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="vnpay" checked>
                        <div>
                            <strong>VNPay</strong>
                            <small>ATM/Visa/Master/QR Banking</small>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="momo">
                        <div>
                            <strong>Ví MoMo</strong>
                            <small>Thanh toán qua ví điện tử MoMo</small>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cash">
                        <div>
                            <strong>Thanh toán tại quầy</strong>
                            <small>Đến điểm bán vé thanh toán</small>
                        </div>
                    </label>
                </div>
            </div>
        </form>

        <aside class="checkout-summary">
            <h3>Tóm tắt đơn hàng</h3>
            <div class="summary-event">
                <h4>{{ $event->title }}</h4>
                <p><i class="bi bi-clock"></i> {{ $event->start_date->format('H:i d/m/Y') }}</p>
                <p><i class="bi bi-geo-alt"></i> {{ $event->venue }}</p>
            </div>
            <div id="summary-items"></div>
            <div class="summary-total">
                <span>Tổng cộng</span>
                <strong id="total-amount">0đ</strong>
            </div>
            <button type="submit" form="bookingForm" class="btn btn-primary btn-block btn-lg">
                <i class="bi bi-lock-fill"></i> Xác nhận đặt vé
            </button>
            <small class="checkout-note">Bằng việc đặt vé, bạn đồng ý với <a href="#">Điều khoản dịch vụ</a>.</small>
        </aside>
    </div>
</section>

<script>
function changeQty(btn, delta) {
    const input = btn.parentElement.querySelector('input[type="number"]');
    let v = parseInt(input.value || 0) + delta;
    if (v < 0) v = 0; if (v > 10) v = 10;
    input.value = v;
    updateTotal();
}
function updateTotal() {
    let total = 0;
    let html = '';
    document.querySelectorAll('input[type="number"][data-price]').forEach(inp => {
        const qty = parseInt(inp.value) || 0;
        if (qty > 0) {
            const price = parseFloat(inp.dataset.price);
            const row = inp.closest('.ticket-select-row');
            const name = row.querySelector('strong').textContent;
            const sub = price * qty;
            total += sub;
            html += `<div class="summary-item"><span>${name} x${qty}</span><span>${sub.toLocaleString('vi-VN')}đ</span></div>`;
        }
    });
    document.getElementById('summary-items').innerHTML = html;
    document.getElementById('total-amount').textContent = total.toLocaleString('vi-VN') + 'đ';
}
</script>
@endsection
