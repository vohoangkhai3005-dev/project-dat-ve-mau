@extends('layouts.app')

@section('title', 'Vé của tôi')

@section('content')
<section class="container section">
    <h1>Vé của tôi</h1>

    @if($bookings->isEmpty())
        <p class="empty">Bạn chưa đặt vé nào. <a href="{{ route('events.index') }}">Khám phá sự kiện</a></p>
    @else
        <div class="my-tickets-list">
            @foreach($bookings as $booking)
                <div class="my-ticket-card">
                    <div class="my-ticket-event">
                        <h3>{{ $booking->event->title }}</h3>
                        <p><i class="bi bi-calendar"></i> {{ $booking->event->start_date->format('H:i d/m/Y') }}</p>
                        <p><i class="bi bi-geo-alt"></i> {{ $booking->event->venue }}</p>
                    </div>
                    <div class="my-ticket-info">
                        <small>Mã đặt vé</small>
                        <strong>{{ $booking->code }}</strong>
                        <span class="status-badge status-{{ $booking->status }}">{{ strtoupper($booking->status) }}</span>
                        <div class="my-ticket-price">{{ number_format($booking->total_amount, 0, ',', '.') }}đ</div>
                    </div>
                    <div class="my-ticket-actions">
                        <a href="{{ route('bookings.confirmation', $booking->code) }}" class="btn btn-outline btn-sm">Chi tiết</a>
                        @if($booking->canCancel())
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="post" onsubmit="return confirm('Hủy vé này?')">
                                @csrf @method('delete')
                                <button class="btn btn-ghost btn-sm">Hủy vé</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        {{ $bookings->links() }}
    @endif
</section>
@endsection
