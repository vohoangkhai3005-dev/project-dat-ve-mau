@extends('layouts.app')
@section('title', 'Bảng điều khiển - Admin')
@section('content')
<section class="container section">
    <h1>Dashboard quản trị</h1>

    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <i class="bi bi-calendar-event"></i>
            <div>
                <small>Tổng sự kiện</small>
                <h2>{{ $stats['total_events'] }}</h2>
            </div>
        </div>
        <div class="stat-card stat-green">
            <i class="bi bi-people"></i>
            <div>
                <small>Người dùng</small>
                <h2>{{ $stats['total_users'] }}</h2>
            </div>
        </div>
        <div class="stat-card stat-yellow">
            <i class="bi bi-ticket"></i>
            <div>
                <small>Đặt vé</small>
                <h2>{{ $stats['total_bookings'] }}</h2>
            </div>
        </div>
        <div class="stat-card stat-pink">
            <i class="bi bi-currency-dollar"></i>
            <div>
                <small>Doanh thu tháng</small>
                <h2>{{ number_format($stats['revenue_month'], 0, ',', '.') }}đ</h2>
            </div>
        </div>
    </div>

    <div class="admin-grid">
        <div>
            <h2>Đặt vé gần đây</h2>
            <table class="data-table">
                <thead><tr><th>Mã</th><th>Khách</th><th>Sự kiện</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @foreach($recentBookings as $b)
                        <tr>
                            <td>{{ $b->code }}</td>
                            <td>{{ $b->user->name }}</td>
                            <td>{{ $b->event->title }}</td>
                            <td>{{ number_format($b->total_amount, 0, ',', '.') }}đ</td>
                            <td><span class="status-badge status-{{ $b->status }}">{{ $b->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <h2>Sự kiện bán chạy</h2>
            @foreach($topEvents as $e)
                <div class="top-event-row">
                    <div>
                        <strong>{{ $e->title }}</strong>
                        <small>{{ $e->bookings_count }} đặt vé</small>
                    </div>
                    <div class="progress-bar">
                        <div style="width: {{ min(100, $e->bookings_count * 5) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
