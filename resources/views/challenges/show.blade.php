@extends('layouts.app')
@section('title', 'Thử thách giải đố')
@section('content')
<a class="back-link" href="{{ route('challenges.index') }}">← Tất cả challenge</a>
<div class="challenge-detail">
<span class="challenge-icon big">◇</span>
<span class="eyebrow">MỖI GỢI Ý LÀ MỘT CÁNH CỬA</span>
<h1>{{ $challenge->title }}</h1>
<p class="muted">Đọc gợi ý và tìm ra điều đang được giấu kín.</p>
<section class="panel challenge-play">
<div class="hint-label">✧ GỢI Ý DÀNH CHO BẠN</div>
<p class="hint preserve-lines">{{ $challenge->hint }}</p>
@if(auth()->user()->isTeacher())<div class="info-box">Challenge đã sẵn sàng. Sinh viên đăng nhập để nhập đáp án và mở nội dung.</div>
<form class="separated" method="post" action="{{ route('challenges.destroy', $challenge) }}" data-confirm="Xóa challenge và file nội dung?">@csrf @method('DELETE')<button class="danger-link">Xóa challenge</button>
</form>@else
@if(isset($incorrect))<div class="alert error" role="alert">Đáp án chưa đúng. Hãy xem lại gợi ý và thử lần nữa.</div>@endif
@if(isset($solvedContent))<div class="solved-banner">
<span>✓</span>
<div>
<strong>Chính xác! Bạn đã mở được nội dung.</strong>
<small>Một khám phá xứng đáng với sự tò mò.</small>
</div>
</div>
<pre class="revealed-content">{{ $solvedContent }}</pre>@endif
<form method="post" action="{{ route('challenges.solve', $challenge) }}" class="form-stack">@csrf<label for="answer">Đáp án của bạn<input id="answer" name="answer" required maxlength="255" autocomplete="off" placeholder="Nhập đáp án không dấu">
</label>
<p class="helper">Không phân biệt chữ hoa/thường. Có thể nhập kèm hoặc bỏ đuôi .txt.</p>
<button class="button full">Mở nội dung <span>↗</span>
</button>
</form>@endif</section>
</div>
@endsection
