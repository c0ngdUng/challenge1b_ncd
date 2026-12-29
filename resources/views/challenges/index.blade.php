@extends('layouts.app')
@section('title', 'Giải đố')
@section('content')
<div class="page-heading">
<div>
<span class="eyebrow">THỬ THÁCH TRÍ TÒ MÒ</span>
<h1>Một gợi ý. Một khám phá.</h1>
<p>Giải câu đố để mở ra nội dung đang chờ phía sau.</p>
</div>
<span class="badge purple">{{ $challenges->total() }} challenge</span>
</div>
@if(auth()->user()->isTeacher())<details class="panel disclosure" @if($errors->any()) open @endif>
<summary>
<span class="disclosure-icon">＋</span>
<div>
<strong>Tạo challenge mới</strong>
<small>Thêm gợi ý và file văn bản chứa nội dung cần mở</small>
</div>
<span class="text-link">Mở biểu mẫu ↓</span>
</summary>
<form method="post" action="{{ route('challenges.store') }}" enctype="multipart/form-data" class="form-stack disclosure-body">@csrf<label>Tiêu đề challenge<input name="title" required maxlength="160" value="{{ old('title') }}" placeholder="Đặt một tiêu đề gợi tò mò">
</label>
<label>Gợi ý cho sinh viên<textarea name="hint" required maxlength="3000" rows="3" placeholder="Viết gợi ý giúp sinh viên tìm ra đáp án…">{{ old('hint') }}</textarea>
</label>
<div class="info-box">Đáp án là tên file TXT bạn chọn. Dùng chữ không dấu/chữ số và đúng một khoảng trắng giữa các từ. Đặt tiêu đề và gợi ý phù hợp, tránh ghi thẳng đáp án.</div>
<label class="upload-zone">
<span class="upload-icon">◇</span>
<strong>Chọn file TXT cho challenge</strong>
<small>Văn bản UTF-8 · Tối đa 256 KB</small>
<input type="file" name="file" required accept=".txt,.TXT,text/plain">
</label>
<div>
<button class="button">Tạo challenge ↗</button>
</div>
</form>
</details>@endif
<div class="challenge-grid">@forelse($challenges as $challenge)<article class="panel challenge-card">
<div class="challenge-top">
<span class="challenge-icon">◇</span>
<span class="badge neutral">GIẢI ĐỐ</span>
</div>
<h2>{{ $challenge->title }}</h2>
<p>{{ \Illuminate\Support\Str::limit($challenge->hint, 180) }}</p>
<div class="challenge-bottom">
<small>{{ $challenge->teacher->name }} · {{ $challenge->created_at->format('d/m') }}</small>
<a class="text-link" href="{{ route('challenges.show', $challenge) }}">{{ auth()->user()->isTeacher() ? 'Xem gợi ý' : 'Thử sức' }} ↗</a>
</div>
</article>@empty<section class="panel span-two">
<div class="empty-state generous">
<span>◇</span>
<h3>Điều bất ngờ đang chờ</h3>
<p>{{ auth()->user()->isTeacher() ? 'Tạo challenge đầu tiên để khơi gợi sự tò mò của lớp.' : 'Giáo viên chưa tạo challenge. Hãy quay lại sau nhé.' }}</p>
</div>
</section>@endforelse</div>{{ $challenges->links() }}
@endsection
