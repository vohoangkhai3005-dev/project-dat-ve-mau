@extends('layouts.app')

@section('title', 'Tất cả sự kiện - DatVe.vn')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>@if(isset($category)) {{ ucfirst($category) }} @else Tất cả sự kiện @endif</h1>
        <p>{{ $events->total() }} sự kiện đang mở đặt vé</p>
    </div>
</section>

<section class="container section">
    <div class="event-grid">
        @forelse($events as $event)
            @include('components.event-card', ['event' => $event])
        @empty
            <p class="empty">Hiện chưa có sự kiện nào.</p>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $events->links() }}</div>
</section>
@endsection
