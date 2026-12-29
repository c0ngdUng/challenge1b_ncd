@extends('layouts.app')
@section('title', 'Chi tiết thành viên')
@section('content')
<a class="back-link" href="{{ route('users.index') }}">← Danh sách thành viên</a>
<div class="profile-layout">
<section class="panel profile-card">
<div class="profile-cover">
</div>
<span class="avatar large {{ $user->isTeacher() ? 'teacher' : '' }}">{{ mb_substr($user->name, 0, 1) }}</span>
<h1>{{ $user->name }}</h1>
<p class="muted">{{ '@'.$user->username }}</p>
<span class="badge {{ $user->isTeacher() ? 'purple' : 'green' }}">{{ $user->isTeacher() ? 'Giáo viên' : 'Sinh viên' }}</span>
<dl class="profile-facts">
<dt>Email</dt>
<dd>{{ $user->email }}</dd>
<dt>Số điện thoại</dt>
<dd>{{ $user->phone }}</dd>
<dt>Tham gia lớp học</dt>
<dd>{{ $user->created_at->format('d/m/Y') }}</dd>
</dl>@if(auth()->user()->id === $user->id)<a class="button secondary full" href="{{ route('profile.edit') }}">Chỉnh sửa hồ sơ</a>@elseif(auth()->user()->isTeacher() && !$user->isTeacher())<a class="button secondary full" href="{{ route('students.edit', $user) }}">Sửa thông tin sinh viên</a>@endif</section>
<div class="panel message-panel">
<div class="panel-heading">
<div>
<h2>Bảng lời nhắn</h2>
<p>Trao đổi công khai trong lớp học.</p>
</div>
<span class="badge neutral">{{ $messages->total() }} lời nhắn</span>
</div>
@if(auth()->id() !== $user->id)<form class="message-compose" method="post" action="{{ route('messages.store', $user) }}">@csrf<label for="body">Gửi lời nhắn đến {{ $user->name }}</label>
<textarea id="body" name="body" rows="3" maxlength="2000" placeholder="Viết điều bạn muốn chia sẻ…" required>{{ old('body') }}</textarea>
<div class="compose-footer">
<small>Tối đa 2.000 ký tự</small>
<button class="button small-button">Gửi lời nhắn ↗</button>
</div>
</form>@endif
<div class="messages-list">@forelse($messages as $message)<article class="message" id="message-{{ $message->id }}">
<span class="avatar small">{{ mb_substr($message->sender->name, 0, 1) }}</span>
<div class="message-main">
<div class="message-heading">
<a href="{{ route('users.show', $message->sender) }}">
<strong>{{ $message->sender->name }}</strong>
</a>
<time>{{ $message->created_at->format('H:i · d/m/Y') }} @if($message->updated_at->gt($message->created_at))<span> · đã sửa</span>@endif</time>
</div>
<p class="preserve-lines">{{ $message->body }}</p>@if($message->sender_id === auth()->id())<div class="message-controls">
<details class="message-edit">
<summary>Sửa lời nhắn</summary>
<form method="post" action="{{ route('messages.update', $message) }}">@csrf @method('PATCH')<label class="sr-only" for="edit-{{ $message->id }}">Nội dung sửa</label>
<textarea id="edit-{{ $message->id }}" name="body" maxlength="2000" required>{{ $message->body }}</textarea>
<button class="button small-button">Lưu lời nhắn</button>
</form>
</details>
<form method="post" action="{{ route('messages.destroy', $message) }}" data-confirm="Xóa lời nhắn đã gửi?">@csrf @method('DELETE')<button class="danger-link">Xóa</button>
</form>
</div>@endif</div>
</article>@empty<div class="empty-state">
<span>☏</span>
<h3>Chưa có lời nhắn</h3>
<p>Một lời chào là khởi đầu của một cuộc trò chuyện.</p>
</div>@endforelse</div>{{ $messages->links() }}</div>
</div>
@endsection
