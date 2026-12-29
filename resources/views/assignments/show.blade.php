@extends('layouts.app')
@section('title', 'Chi tiết bài tập')
@section('content')
<a class="back-link" href="{{ route('assignments.index') }}">← Tất cả bài tập</a>
<div class="page-heading">
<div>
<span class="eyebrow">BÀI TẬP LỚP HỌC</span>
<h1>{{ $assignment->title }}</h1>
<p>{{ $assignment->teacher->name }} · Đăng ngày {{ $assignment->created_at->format('d/m/Y') }}</p>
</div>
</div>
<div class="detail-columns">
<section class="panel padded">
<h2>Hướng dẫn bài tập</h2>
<p class="preserve-lines description">{{ $assignment->description ?: 'Tải file đính kèm để xem nội dung bài tập.' }}</p>
<div class="download-card">
<span class="file-icon">▤</span>
<div>
<strong>{{ $assignment->original_name }}</strong>
<small>{{ number_format($assignment->size / 1024, 1) }} KB</small>
</div>
<a class="button secondary small-button" href="{{ route('assignments.download', $assignment) }}">Tải đề bài ↓</a>
</div>
</section>
<section class="panel padded">@if(auth()->user()->isTeacher())<span class="stat-icon violet">♧</span>
<h2>Quản lý bài làm</h2>
<p class="muted">Chỉ giáo viên được xem danh sách và tải bài làm của sinh viên.</p>
<a class="button full" href="{{ route('submissions.index', $assignment) }}">Xem danh sách bài nộp →</a>
<form class="separated" method="post" action="{{ route('assignments.destroy', $assignment) }}" data-confirm="Xóa bài tập này và tất cả bài nộp liên quan?">@csrf @method('DELETE')<button class="danger-link">Xóa bài tập</button>
</form>@else<h2>{{ $submission ? 'Bài làm đã được gửi' : 'Nộp bài làm' }}</h2>@if($submission)<div class="alert success">✓ Đã nộp lúc {{ $submission->updated_at->format('H:i · d/m/Y') }}<small class="block">{{ $submission->original_name }}</small>
</div>
<p class="muted">Bạn có thể nộp lại để thay thế bài làm trước đó.</p>@else<p class="muted">Chọn file bài làm tương ứng với bài tập này.</p>@endif<form method="post" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data" class="form-stack">@csrf<label class="upload-zone compact-upload">
<span class="upload-icon">↥</span>
<strong>Chọn file bài làm</strong>
<small>Tài liệu, ZIP hoặc ảnh · Tối đa 10 MB</small>
<input type="file" name="file" required accept=".txt,.csv,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.png,.jpg,.jpeg">
</label>
<button class="button full">{{ $submission ? 'Nộp lại bài làm' : 'Gửi bài làm' }} ↗</button>
</form>
<p class="helper">Giáo viên sẽ nhận được bài làm sau khi bạn gửi.</p>@endif</section>
</div>
@endsection
