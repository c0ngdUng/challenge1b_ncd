@extends('layouts.app')
@section('title', 'Bài tập')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">HỌC TẬP MỖI NGÀY</span>
<h1>Bài tập của lớp</h1>
<p>{{ auth()->user()->isTeacher() ? 'Chia sẻ tài liệu và theo dõi bài làm của sinh viên.' : 'Tải đề bài, hoàn thành bài làm và gửi đến giáo viên.' }}</p>
</div>
<span class="badge neutral">{{ $assignments->total() }} bài tập</span>
</div>
@if(auth()->user()->isTeacher())<details class="panel disclosure" @if($errors->any()) open @endif>
<summary>
<span class="disclosure-icon">＋</span>
<div>
<strong>Giao bài tập mới</strong>
<small>Đính kèm đề bài hoặc tài liệu học tập</small>
</div>
<span class="text-link">Mở biểu mẫu ↓</span>
</summary>
<form method="post" action="{{ route('assignments.store') }}" enctype="multipart/form-data" class="form-stack disclosure-body">@csrf<label>Tiêu đề bài tập<input name="title" value="{{ old('title') }}" required maxlength="160" placeholder="Ví dụ: Bài tập lập trình Web tuần 1">
</label>
<label>Hướng dẫn<textarea name="description" maxlength="5000" rows="3" placeholder="Nội dung và yêu cầu dành cho sinh viên…">{{ old('description') }}</textarea>
</label>
<label class="upload-zone">
<span class="upload-icon">↥</span>
<strong>Chọn file đề bài</strong>
<small>Tài liệu, ZIP, PNG/JPG · Tối đa 10 MB</small>
<input type="file" name="file" required accept=".txt,.csv,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.png,.jpg,.jpeg">
</label>
<div>
<button class="button">Giao bài tập ↗</button>
</div>
</form>
</details>@endif
<div class="assignment-list">@forelse($assignments as $assignment)<article class="panel assignment-card">
<span class="file-icon large-file">▤</span>
<div class="assignment-info">
<span class="eyebrow">{{ strtoupper(pathinfo($assignment->original_name, PATHINFO_EXTENSION)) }} · {{ number_format($assignment->size / 1024, 1) }} KB</span>
<h2>
<a href="{{ route('assignments.show', $assignment) }}">{{ $assignment->title }}</a>
</h2>
<p>{{ \Illuminate\Support\Str::limit($assignment->description ?: 'Mở chi tiết để xem tài liệu và yêu cầu bài tập.', 140) }}</p>
<small>{{ $assignment->teacher->name }} <span class="dot-sep">·</span> {{ $assignment->created_at->format('d/m/Y') }}</small>
</div>
<a class="button secondary" href="{{ route('assignments.show', $assignment) }}">Xem bài tập →</a>
</article>@empty<section class="panel">
<div class="empty-state generous">
<span>▤</span>
<h3>Trang mới cho những bài học mới</h3>
<p>{{ auth()->user()->isTeacher() ? 'Mở biểu mẫu phía trên để giao bài tập đầu tiên.' : 'Giáo viên chưa đăng bài tập. Hãy quay lại sau nhé.' }}</p>
</div>
</section>@endforelse</div>{{ $assignments->links() }}
@endsection
