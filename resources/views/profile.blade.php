@extends('layouts.app')
@section('title', 'Hồ sơ cá nhân')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">THÔNG TIN CỦA BẠN</span>
<h1>Hồ sơ cá nhân</h1>
<p>Giữ thông tin liên hệ của bạn luôn được cập nhật.</p>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ route('profile.update') }}">@csrf @method('PATCH')<div class="form-section-title">
<span>01</span>
<div>
<h2>Thông tin tài khoản</h2>
<p>Tên đăng nhập và họ tên do giáo viên quản lý.</p>
</div>
</div>
<div class="form-grid">
<label>Tên đăng nhập<input value="{{ $user->username }}" disabled>
</label>
<label>Họ và tên<input value="{{ $user->name }}" disabled>
</label>
<label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
</label>
<label>Số điện thoại<input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required pattern="\+?[0-9]{8,15}" autocomplete="tel">
</label>
</div>
<div class="form-section-title separated">
<span>02</span>
<div>
<h2>Đổi mật khẩu</h2>
<p>Để trống phần này nếu bạn chưa cần thay đổi mật khẩu.</p>
</div>
</div>
<div class="form-grid">
<label class="span-two">Mật khẩu hiện tại<input type="password" name="current_password" autocomplete="current-password">
</label>
<label>Mật khẩu mới<input type="password" name="password" minlength="8" autocomplete="new-password">
<small>Ít nhất 8 ký tự, gồm chữ hoa, thường, số và ký tự đặc biệt.</small>
</label>
<label>Xác nhận mật khẩu mới<input type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
</label>
</div>
<div class="form-actions">
<a class="button secondary" href="{{ route('users.show', $user) }}">Xem trang cá nhân</a>
<button class="button">Lưu thay đổi →</button>
</div>
</form>
</section>
@endsection
