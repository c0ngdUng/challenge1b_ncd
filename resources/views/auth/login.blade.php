<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Đăng nhập · challenge1_ncd</title>
<link rel="icon" href="{{ asset('favicon.svg') }}">
<link rel="stylesheet" href="{{ asset('app.css') }}">
<script src="{{ asset('app.js') }}" defer>
</script>
</head>
<body class="login-page">
<main class="login-grid">
<section class="login-story">
<a class="brand" href="{{ route('login') }}">
<span class="brand-mark">c<span>1</span>
</span>
<span>Classroom<small>challenge1_ncd</small>
</span>
</a>
<div class="login-story-body">
<span class="eyebrow light">KHÔNG GIAN HỌC TẬP KẾT NỐI</span>
<h1>Lớp học của bạn,<br>trong một<br>
<em>không gian mới.</em>
</h1>
<p>Kết nối thành viên, quản lý bài tập và cùng nhau khám phá những câu đố thú vị.</p>
<div class="illustration" aria-hidden="true">
<div class="mini-card mini-back">
<span>◇</span>
<strong>Một gợi ý mới</strong>
<small>Sẵn sàng khám phá?</small>
</div>
<div class="mini-card mini-front">
<div class="mini-label">LỚP HỌC CỦA CHÚNG TA</div>
<div class="mini-avatars">
<b>A</b>
<b>H</b>
<b>N</b>
<b>+</b>
</div>
<strong>Cùng học. Cùng tiến bộ.</strong>
<div class="mini-progress">
<i>
</i>
</div>
</div>
<div class="float-star">✧</div>
</div>
</div>
<div class="login-story-footer">LARAVEL <span>✦</span> MYSQL <span>✦</span> CHALLENGE 1B</div>
</section>
<section class="login-form-side">
<div class="login-form-wrap">
<span class="badge purple">CHÀO MỪNG TRỞ LẠI</span>
<h2>Đăng nhập lớp học</h2>
<p class="muted">Nhập tài khoản của bạn để tiếp tục.</p>
@if(session('status'))<div class="alert success" role="status">{{ session('status') }}</div>@endif
@if($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>@endif
<form method="post" action="{{ route('login') }}" class="form-stack">@csrf<label>Tên đăng nhập<input name="username" value="{{ old('username') }}" required maxlength="50" autocomplete="username" placeholder="Nhập tên đăng nhập" autofocus>
</label>
<label>Mật khẩu<span class="password-wrap">
<input type="password" name="password" required maxlength="255" autocomplete="current-password" placeholder="Nhập mật khẩu">
<button type="button" class="password-toggle" aria-label="Hiện mật khẩu">Hiện</button>
</span>
</label>
<button class="button full" type="submit">Đăng nhập <span>→</span>
</button>
</form>
<div class="login-note">
<span>ⓘ</span>
<p>Tài khoản được giáo viên cấp.<br>Liên hệ giáo viên nếu bạn cần hỗ trợ đăng nhập.</p>
</div>
<div class="login-form-footer">Một nơi cho mọi hoạt động của lớp học.</div>
</div>
</section>
</main>
</body>
</html>
