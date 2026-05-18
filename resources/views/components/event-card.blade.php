<article class="event-card">
    <a href="{{ route('events.show', $event->slug) }}" class="event-card-image">
        @if($event->image)
            <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}">
        @else
            <div class="event-placeholder" style="background: linear-gradient(135deg, #6366f1, #ec4899);">
                <i class="bi bi-music-note-beamed"></i>
            </div>
        @endif
        @if($event->is_featured)
            <span class="event-badge"><i class="bi bi-star-fill"></i> Nổi bật</span>
        @endif
        <div class="event-date-badge">
            <span class="day">{{ $event->start_date->format('d') }}</span>
            <span class="month">{{ strtoupper($event->start_date->isoFormat('MMM')) }}</span>
        </div>
    </a>
    <div class="event-card-body">
        <span class="event-category">{{ ucfirst($event->category) }}</span>
        <h3><a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h3>
        <p class="event-meta">
            <i class="bi bi-geo-alt"></i> {{ $event->venue }}, {{ $event->city }}
        </p>
        <p class="event-meta">
            <i class="bi bi-clock"></i> {{ $event->start_date->format('H:i - d/m/Y') }}
        </p>
        <div class="event-card-footer">
            <div>
                <small>Từ</small>
                <div class="event-price">{{ number_format($event->min_price, 0, ',', '.') }}đ</div>
            </div>
            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-primary btn-sm">Đặt vé</a>
        </div>
    </div>
</article>
