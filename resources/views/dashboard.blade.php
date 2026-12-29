@extends('layouts.app')
@section('title', 'Tổng quan')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">KHÔNG GIAN CỦA BẠN</span>
<h1>Chào {{ auth()->user()->name }} <span class="wave">✦</span>
</h1>
<p>Mỗi ngày là một cơ hội để học thêm điều mới.</p>
</div>
<span class="date-chip">{{ now()->format('d / m / Y') }}</span>
</div>
<section class="welcome-banner">
<div>
<span class="badge translucent">LỚP HỌC KẾT NỐI</span>
<h2>{{ auth()->user()->isTeacher() ? 'Truyền cảm hứng, mở tri thức.' : 'Sẵn sàng cho bài học tiếp theo?' }}</h2>
<p>{{ auth()->user()->isTeacher() ? 'Quản lý thành viên, giao bài và tạo những thử thách mới cho lớp học.' : 'Theo dõi bài tập, kết nối bạn bè và thử sức với những câu đố mới.' }}</p>
<a class="button white" href="{{ route('assignments.index') }}">{{ auth()->user()->isTeacher() ? 'Quản lý bài tập' : 'Khám phá bài tập' }} <span>↗</span>
</a>
</div>
<div class="banner-art" aria-hidden="true">
<div class="orbit orbit-one">
</div>
<div class="orbit orbit-two">
</div>
<span class="art-book">▤</span>
<span class="art-star">✦</span>
<span class="art-diamond">◇</span>
</div>
</section>
<div class="stats-grid">
<a href="{{ route('users.index', ['role' => 'student']) }}" class="stat-card">
<span class="stat-icon violet">♧</span>
<div>
<span>Sinh viên</span>
<strong>{{ $studentCount }}</strong>
</div>
<span class="stat-arrow">↗</span>
</a>
<a href="{{ route('users.index', ['role' => 'teacher']) }}" class="stat-card">
<span class="stat-icon blue">♙</span>
<div>
<span>Giáo viên</span>
<strong>{{ $teacherCount }}</strong>
</div>
<span class="stat-arrow">↗</span>
</a>
<a href="{{ route('assignments.index') }}" class="stat-card">
<span class="stat-icon peach">▤</span>
<div>
<span>Bài tập</span>
<strong>{{ $assignmentCount }}</strong>
</div>
<span class="stat-arrow">↗</span>
</a>
<a href="{{ route('challenges.index') }}" class="stat-card">
<span class="stat-icon mint">◇</span>
<div>
<span>Challenge</span>
<strong>{{ $challengeCount }}</strong>
</div>
<span class="stat-arrow">↗</span>
</a>
</div>
<div class="dashboard-columns">
<section class="panel">
<div class="panel-heading">
<div>
<h2>Bài tập gần đây</h2>
<p>Nội dung mới từ lớp học</p>
</div>
<a class="text-link" href="{{ route('assignments.index') }}">Xem tất cả →</a>
</div>@forelse($assignments as $assignment)<a class="activity-row" href="{{ route('assignments.show', $assignment) }}">
<span class="file-icon">▤</span>
<div>
<strong>{{ $assignment->title }}</strong>
<small>{{ $assignment->teacher->name }} · {{ $assignment->created_at->format('d/m/Y') }}</small>
</div>
<span class="row-arrow">→</span>
</a>@empty<div class="empty-state">
<span>▤</span>
<h3>Chưa có bài tập</h3>
<p>{{ auth()->user()->isTeacher() ? 'Tạo bài tập đầu tiên để bắt đầu buổi học.' : 'Bài tập mới sẽ xuất hiện tại đây.' }}</p>
<a class="button secondary" href="{{ route('assignments.index') }}">Đến trang bài tập</a>
</div>@endforelse</section>
<section class="panel">
<div class="panel-heading">
<div>
<h2>Lời nhắn cho bạn</h2>
<p>Kết nối từ các thành viên</p>
</div>
<span class="round-icon">↗</span>
</div>@forelse($messages as $message)<div class="message-preview">
<span class="avatar small">{{ mb_substr($message->sender->name, 0, 1) }}</span>
<div>
<strong>{{ $message->sender->name }}</strong>
<p>{{ \Illuminate\Support\Str::limit($message->body, 90) }}</p>
<small>{{ $message->created_at->format('H:i · d/m') }}</small>
</div>
</div>@empty<div class="empty-state compact">
<span>☏</span>
<h3>Chờ một lời chào</h3>
<p>Ghé trang thành viên để gửi lời nhắn cho bạn bè và giáo viên.</p>
</div>@endforelse<a class="panel-bottom-link" href="{{ route('users.show', auth()->user()) }}">Xem trang cá nhân →</a>
</section>
</div>
@endsection
