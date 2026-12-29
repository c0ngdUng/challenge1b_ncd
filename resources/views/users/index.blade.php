@extends('layouts.app')
@section('title', 'Thành viên')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">CÙNG NHAU HỌC TẬP</span>
<h1>Thành viên lớp học</h1>
<p>Gặp gỡ, kết nối và trao đổi với mọi người trong lớp.</p>
</div>@if(auth()->user()->isTeacher())<a class="button" href="{{ route('students.create') }}">＋ Thêm sinh viên</a>@endif</div>
<section class="panel">
<div class="toolbar">
<form method="get" class="search-form">
<label class="sr-only" for="q">Tìm thành viên</label>
<input id="q" name="q" value="{{ $q }}" maxlength="120" placeholder="Tìm tên, tài khoản hoặc email…">
<label class="sr-only" for="role">Vai trò</label>
<select id="role" name="role">
<option value="">Tất cả vai trò</option>
<option value="teacher" @selected(request('role') === 'teacher')>Giáo viên</option>
<option value="student" @selected(request('role') === 'student')>Sinh viên</option>
</select>
<button class="button secondary">Tìm kiếm</button>@if(request()->filled('q') || request()->filled('role'))<a class="text-link" href="{{ route('users.index') }}">Đặt lại</a>@endif</form>
<span class="muted">{{ $users->total() }} thành viên</span>
</div>
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Thành viên</th>
<th>Vai trò</th>
<th>Liên hệ</th>
<th class="align-right">Thao tác</th>
</tr>
</thead>
<tbody>@forelse($users as $user)<tr>
<td>
<a href="{{ route('users.show', $user) }}" class="member-cell">
<span class="avatar {{ $user->isTeacher() ? 'teacher' : '' }}">{{ mb_substr($user->name, 0, 1) }}</span>
<div>
<strong>{{ $user->name }}</strong>
<small>{{ '@'.$user->username }}</small>
</div>
</a>
</td>
<td>
<span class="badge {{ $user->isTeacher() ? 'purple' : 'green' }}">{{ $user->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</span>
</td>
<td>
<span>{{ $user->email }}</span>
<small class="block muted">{{ $user->phone }}</small>
</td>
<td>
<div class="row-actions">
<a class="text-link" href="{{ route('users.show', $user) }}">Chi tiết ↗</a>@if(auth()->user()->isTeacher() && !$user->isTeacher())<a class="subtle-link" href="{{ route('students.edit', $user) }}">Sửa</a>
<form method="post" action="{{ route('students.destroy', $user) }}" data-confirm="Xóa sinh viên này và các bài nộp, lời nhắn liên quan?">@csrf @method('DELETE')<button class="danger-link">Xóa</button>
</form>@endif</div>
</td>
</tr>@empty<tr>
<td colspan="4">
<div class="empty-state">
<h3>Không tìm thấy thành viên</h3>
<p>Thử tìm kiếm bằng tên hoặc tài khoản khác.</p>
</div>
</td>
</tr>@endforelse</tbody>
</table>
</div>{{ $users->links() }}</section>
@endsection
