@extends('layouts.app')

@section('title', 'Đặt vé thành công')

@section('content')
<section class="container section">
    <div class="confirmation-box">
        <div class="confirmation-icon"><i class="bi bi-check-circle-fill"></i></div>
        <h1>Đặt vé thành công!</h1>
        <p>Mã đặt vé của bạn: <strong>{{ $booking->code }}</strong></p>
        <p>Chi tiết vé đã được gửi tới <strong>{{ $booking->customer_email }}</strong></p>

        <div class="ticket-preview">
            <div class="ticket-preview-header">
                <h2>{{ $booking->event->title }}</h2>
                <span class="status-badge status-{{ $booking->status }}">{{ strtoupper($booking->status) }}</span>
            </div>
            <div class="ticket-info-row">
                <div><small>Thời gian</small><strong>{{ $booking->event->start_date->format('H:i d/m/Y') }}</strong></div>
                <div><small>Địa điểm</small><strong>{{ $booking->event->venue }}</strong></div>
            </div>
            <table class="ticket-items">
                <thead>
                    <tr><th>Loại vé</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr>
                </thead>
                <tbody>
                    @foreach($booking->items as $item)
                        <tr>
                            <td>{{ $item->ticket->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                            <td>{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3"><strong>Tổng cộng</strong></td>
                        <td><strong>{{ number_format($booking->total_amount, 0, ',', '.') }}đ</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($booking->status === 'pending')
            <form action="{{ route('payment.vnpay.create', $booking->id) }}" method="post">
                @csrf
                <button class="btn btn-primary btn-lg"><i class="bi bi-credit-card"></i> Thanh toán ngay</button>
            </form>
        @endif

        <div class="confirmation-actions">
            <a href="{{ route('bookings.my-tickets') }}" class="btn btn-outline">Xem vé của tôi</a>
            <a href="{{ route('home') }}" class="btn btn-ghost">Về trang chủ</a>
        </div>
    </div>
</section>
@endsection
