@extends('layouts.app')

@section('title', $event->title . ' - DatVe.vn')

@section('content')
<section class="event-hero" @if($event->banner) style="background-image: url('{{ asset('storage/'.$event->banner) }}');" @endif>
    <div class="event-hero-overlay">
        <div class="container">
            <span class="event-category-tag">{{ ucfirst($event->category) }}</span>
            <h1>{{ $event->title }}</h1>
            <div class="event-hero-meta">
                <span><i class="bi bi-calendar3"></i> {{ $event->start_date->isoFormat('dddd, DD/MM/YYYY • HH:mm') }}</span>
                <span><i class="bi bi-geo-alt"></i> {{ $event->venue }}, {{ $event->city }}</span>
            </div>
        </div>
    </div>
</section>

<section class="container event-detail">
    <div class="event-main">
        <div class="event-section">
            <h2>Giới thiệu sự kiện</h2>
            <div class="event-description">{!! nl2br(e($event->description)) !!}</div>
        </div>

        <div class="event-section">
            <h2>Thông tin chi tiết</h2>
            <table class="info-table">
                <tr><th>Thời gian</th><td>{{ $event->start_date->format('H:i d/m/Y') }} - {{ $event->end_date->format('H:i d/m/Y') }}</td></tr>
                <tr><th>Địa điểm</th><td>{{ $event->venue }}</td></tr>
                <tr><th>Địa chỉ</th><td>{{ $event->address }}</td></tr>
                <tr><th>Nhà tổ chức</th><td>{{ $event->organizer }}</td></tr>
                <tr><th>Tổng số vé</th><td>{{ number_format($event->total_seats) }} vé</td></tr>
                <tr><th>Còn lại</th><td><span class="badge-availability">{{ number_format($event->available_seats) }} vé</span></td></tr>
            </table>
        </div>

        <div class="event-section">
            <h2>Bảng giá vé</h2>
            <div class="ticket-types">
                @foreach($event->tickets as $ticket)
                    <div class="ticket-type-card" style="--ticket-color: {{ $ticket->color }};">
                        <div class="ticket-type-header">
                            <h3>{{ $ticket->name }}</h3>
                            <span class="ticket-type-badge">{{ $ticket->type }}</span>
                        </div>
                        <p>{{ $ticket->description }}</p>
                        <div class="ticket-type-footer">
                            <div class="ticket-price">{{ number_format($ticket->price, 0, ',', '.') }}đ</div>
                            <small>Còn {{ $ticket->available() }} vé</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <aside class="event-sidebar">
        <div class="booking-box">
            <div class="booking-price-range">
                <small>Giá vé từ</small>
                <h2>{{ number_format($event->min_price, 0, ',', '.') }}đ</h2>
            </div>

            @if($event->isSoldOut())
                <button class="btn btn-secondary btn-block" disabled>Hết vé</button>
            @else
                <a href="{{ route('bookings.checkout', $event->slug) }}" class="btn btn-primary btn-block btn-lg">
                    <i class="bi bi-ticket-perforated"></i> Đặt vé ngay
                </a>
                <button class="btn btn-outline btn-block" onclick="openChatbot('Tôi muốn đặt vé sự kiện {{ $event->title }}')">
                    <i class="bi bi-chat-dots"></i> Hỏi AI tư vấn
                </button>
            @endif

            <ul class="booking-perks">
                <li><i class="bi bi-shield-check"></i> Vé chính hãng 100%</li>
                <li><i class="bi bi-lightning"></i> E-ticket gửi qua email</li>
                <li><i class="bi bi-arrow-repeat"></i> Hủy miễn phí trước 24h</li>
            </ul>
        </div>

        @if($relatedEvents->isNotEmpty())
            <div class="related-events">
                <h3>Có thể bạn quan tâm</h3>
                @foreach($relatedEvents as $rel)
                    <a href="{{ route('events.show', $rel->slug) }}" class="related-item">
                        <div class="related-date">
                            <span>{{ $rel->start_date->format('d') }}</span>
                            <small>{{ strtoupper($rel->start_date->isoFormat('MMM')) }}</small>
                        </div>
                        <div>
                            <h4>{{ $rel->title }}</h4>
                            <small>{{ $rel->venue }}</small>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </aside>
</section>
@endsection
