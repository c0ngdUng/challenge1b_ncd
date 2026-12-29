<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>@yield('title', 'Tổng quan') · challenge1_ncd</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('app.css') }}">
<script src="{{ asset('app.js') }}" defer>
</script>
</head>
<body>
<a class="skip" href="#content">Chuyển đến nội dung</a>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
<a class="brand" href="{{ route('dashboard') }}">
<span class="brand-mark">c<span>1</span>
</span>
<span>Classroom<small>challenge1_ncd · Laravel</small>
</span>
</a>
<button type="button" class="menu-close" aria-label="Đóng menu">×</button>
<div class="workspace-label">KHÔNG GIAN LỚP HỌC</div>
<nav aria-label="Điều hướng chính">
<a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
<span class="nav-symbol">▦</span>Tổng quan</a>
<a class="nav-item {{ request()->routeIs('users.*', 'students.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
<span class="nav-symbol">♧</span>Thành viên</a>
<a class="nav-item {{ request()->routeIs('assignments.*', 'submissions.*') ? 'active' : '' }}" href="{{ route('assignments.index') }}">
<span class="nav-symbol">▤</span>Bài tập</a>
<a class="nav-item {{ request()->routeIs('challenges.*') ? 'active' : '' }}" href="{{ route('challenges.index') }}">
<span class="nav-symbol">◇</span>Giải đố</a>
<div class="nav-divider">
</div>
<a class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
<span class="nav-symbol">⚙</span>Hồ sơ cá nhân</a>
</nav>
<div class="sidebar-note">
<span class="badge purple">CHALLENGE 1B</span>
<h3>Một lớp học.<br>Nhiều kết nối.</h3>
<p>Học tập, chia sẻ và khám phá mỗi ngày.</p>
</div>
<div class="sidebar-user">
<span class="avatar small">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
<div>
<strong>{{ auth()->user()->username }}</strong>
<small>{{ auth()->user()->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</small>
</div>
<form method="post" action="{{ route('logout') }}">@csrf<button class="icon-button" title="Đăng xuất" aria-label="Đăng xuất">↪</button>
</form>
</div>
</aside>
<button type="button" class="menu-backdrop" aria-label="Đóng bảng điều hướng"></button>
<div class="main-shell">
<header class="topbar">
<div>
<button class="menu-toggle" aria-label="Mở menu" aria-expanded="false" aria-controls="sidebar">☰</button>
<span class="muted">Lớp học</span>
<span class="crumb">/</span>
<strong>@yield('title', 'Tổng quan')</strong>
</div>
<div class="topbar-right">
<span class="top-status">
<i>
</i>Không gian học tập</span>
<span class="badge {{ auth()->user()->isTeacher() ? 'purple' : 'green' }}">{{ auth()->user()->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</span>
</div>
</header>
<main id="content" class="content">
@if(session('status'))<div class="alert success" role="status">
<strong>✓</strong> {{ session('status') }}</div>@endif
@if($errors->any())<div class="alert error" role="alert">
<strong>Vui lòng kiểm tra lại thông tin</strong>
<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>@endif
@yield('content')
<footer class="footer">
<span>challenge1_ncd <span class="dot-sep">·</span> Quản lý lớp học</span>
<span>Laravel & MySQL <span class="dot-sep">·</span> Challenge 1b</span>
</footer>
</main>
</div>
</div>
</body>
</html>
