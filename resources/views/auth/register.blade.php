@extends('layouts.app')
@section('title', 'Đăng ký - DatVe.vn')
@section('content')
<section class="container auth-section">
    <div class="auth-card">
        <h1>Đăng ký tài khoản</h1>
        <p>Tạo tài khoản miễn phí để đặt vé nhanh chóng.</p>
        <form action="{{ route('register') }}" method="post">
            @csrf
            <div class="form-field">
                <label>Họ và tên</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<small class="error">{{ $message }}</small>@enderror
            </div>
            <div class="form-field">
                <label>Số điện thoại</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required>
            </div>
            <div class="form-field">
                <label>Mật khẩu</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <div class="form-field">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" required minlength="6">
            </div>
            <button class="btn btn-primary btn-block btn-lg">Đăng ký</button>
        </form>
        <p class="auth-footer">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
    </div>
</section>
@endsection
