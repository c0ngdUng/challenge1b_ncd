@extends('layouts.app')
@section('title', $student->exists ? 'Sửa sinh viên' : 'Thêm sinh viên')
@section('content')
<a class="back-link" href="{{ route('users.index') }}">← Danh sách thành viên</a>
<div class="page-heading">
<div>
<span class="eyebrow">QUẢN LÝ THÀNH VIÊN</span>
<h1>{{ $student->exists ? 'Cập nhật sinh viên' : 'Thêm sinh viên mới' }}</h1>
<p>Điền thông tin để {{ $student->exists ? 'cập nhật hồ sơ sinh viên.' : 'cấp tài khoản tham gia lớp học.' }}</p>
</div>
</div>
<section class="panel form-panel">
<form method="post" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">@csrf @if($student->exists) @method('PUT') @endif<div class="form-section-title">
<span>01</span>
<div>
<h2>Thông tin sinh viên</h2>
<p>Tất cả các trường bên dưới đều bắt buộc.</p>
</div>
</div>
<div class="form-grid">
<label>Tên đăng nhập<input name="username" value="{{ old('username', $student->username) }}" required maxlength="50" pattern="[a-zA-Z0-9_]+" autocomplete="off">
<small>Chữ không dấu, chữ số và dấu gạch dưới.</small>
</label>
<label>Họ và tên<input name="name" value="{{ old('name', $student->name) }}" required maxlength="120" autocomplete="name">
</label>
<label>Email<input type="email" name="email" value="{{ old('email', $student->email) }}" required maxlength="255" autocomplete="email">
</label>
<label>Số điện thoại<input type="tel" name="phone" value="{{ old('phone', $student->phone) }}" required pattern="\+?[0-9]{8,15}" autocomplete="tel">
</label>
</div>
<div class="form-section-title separated">
<span>02</span>
<div>
<h2>Mật khẩu đăng nhập</h2>
<p>{{ $student->exists ? 'Để trống cả hai ô nếu giữ mật khẩu hiện tại.' : 'Ít nhất 8 ký tự, gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.' }}</p>
</div>
</div>
<div class="form-grid">
<label>{{ $student->exists ? 'Mật khẩu mới' : 'Mật khẩu' }}<input type="password" name="password" @required(!$student->exists) minlength="8" autocomplete="new-password">
</label>
<label>Xác nhận mật khẩu<input type="password" name="password_confirmation" @required(!$student->exists) minlength="8" autocomplete="new-password">
</label>
</div>
<div class="form-actions">
<a href="{{ route('users.index') }}" class="button secondary">Hủy</a>
<button class="button">{{ $student->exists ? 'Lưu thay đổi' : 'Tạo tài khoản sinh viên' }} →</button>
</div>
</form>
</section>
@endsection
