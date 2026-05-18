@extends('layouts.app')
@section('title', 'Đăng nhập - DatVe.vn')
@section('content')
<section class="container auth-section">
    <div class="auth-card">
        <h1>Đăng nhập</h1>
        <p>Chào mừng bạn quay trở lại DatVe!</p>
        <form action="{{ route('login') }}" method="post">
            @csrf
            <div class="form-field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email')<small class="error">{{ $message }}</small>@enderror
            </div>
            <div class="form-field">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
            </div>
            <label class="checkbox-row">
                <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
            </label>
            <button class="btn btn-primary btn-block btn-lg">Đăng nhập</button>
        </form>
        <p class="auth-footer">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a></p>
    </div>
</section>
@endsection
