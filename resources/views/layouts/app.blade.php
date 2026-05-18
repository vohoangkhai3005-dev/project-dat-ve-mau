<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DatVe.vn - Đặt vé sự kiện trực tuyến')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="logo">
                <i class="bi bi-ticket-perforated-fill"></i>
                <span>DatVe<span class="logo-accent">.vn</span></span>
            </a>

            <nav class="main-nav">
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('events.index') }}">Sự kiện</a>
                <a href="{{ route('events.category', 'concert') }}">Concert</a>
                <a href="{{ route('events.category', 'theater') }}">Sân khấu</a>
                <a href="{{ route('events.category', 'sports') }}">Thể thao</a>
                @auth
                    <a href="{{ route('bookings.my-tickets') }}">Vé của tôi</a>
                @endauth
            </nav>

            <div class="header-actions">
                <form action="{{ route('search') }}" method="get" class="search-mini">
                    <i class="bi bi-search"></i>
                    <input name="q" placeholder="Tìm sự kiện..." value="{{ request('q') }}">
                </form>

                @auth
                    <div class="user-menu">
                        <button class="user-btn">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="user-dropdown">
                            <a href="{{ route('bookings.my-tickets') }}"><i class="bi bi-ticket"></i> Vé của tôi</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer"></i> Quản trị</a>
                            @endif
                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                                <button type="submit"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Đăng ký</a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="flash flash-success container">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flash flash-error container">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h4>DatVe.vn</h4>
                <p>Hệ thống đặt vé sự kiện trực tuyến hàng đầu Việt Nam. Tích hợp AI Chatbot hỗ trợ 24/7.</p>
            </div>
            <div>
                <h4>Khám phá</h4>
                <a href="{{ route('events.category', 'concert') }}">Concert</a>
                <a href="{{ route('events.category', 'theater') }}">Sân khấu</a>
                <a href="{{ route('events.category', 'sports') }}">Thể thao</a>
                <a href="{{ route('events.category', 'workshop') }}">Workshop</a>
            </div>
            <div>
                <h4>Hỗ trợ</h4>
                <a href="#">Hướng dẫn đặt vé</a>
                <a href="#">Chính sách hoàn vé</a>
                <a href="#">Câu hỏi thường gặp</a>
                <a href="#">Liên hệ CSKH</a>
            </div>
            <div>
                <h4>Liên hệ</h4>
                <p><i class="bi bi-telephone"></i> 1900 1234</p>
                <p><i class="bi bi-envelope"></i> support@datve.vn</p>
                <p><i class="bi bi-geo-alt"></i> Hà Nội - TP.HCM</p>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; {{ date('Y') }} DatVe.vn - Powered by Laravel 11 &amp; Claude AI.</p>
        </div>
    </footer>

    {{-- AI Chatbot Widget --}}
    @include('components.chatbot-widget')

    <script>window.APP_BASE = '{{ rtrim(url('/'), '/') }}';</script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/chatbot.js') }}"></script>
    @stack('scripts')
</body>
</html>
