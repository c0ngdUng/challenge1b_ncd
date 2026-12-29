@extends('layouts.app')
@section('title', 'Danh sách bài nộp')
@section('content')
<a class="back-link" href="{{ route('assignments.show', $assignment) }}">← Chi tiết bài tập</a>
<div class="page-heading">
<div>
<span class="eyebrow">DÀNH CHO GIÁO VIÊN</span>
<h1>Danh sách bài nộp</h1>
<p>{{ $assignment->title }}</p>
</div>
<span class="badge purple">{{ $submissions->total() }} bài làm</span>
</div>
<section class="panel">
<div class="table-wrap">
<table>
<thead>
<tr>
<th>Sinh viên</th>
<th>File bài làm</th>
<th>Lần nộp gần nhất</th>
<th class="align-right">Tải xuống</th>
</tr>
</thead>
<tbody>@forelse($submissions as $submission)<tr>
<td>
<a class="member-cell" href="{{ route('users.show', $submission->student) }}">
<span class="avatar">{{ mb_substr($submission->student->name, 0, 1) }}</span>
<div>
<strong>{{ $submission->student->name }}</strong>
<small>{{ '@'.$submission->student->username }}</small>
</div>
</a>
</td>
<td>
<strong>{{ $submission->original_name }}</strong>
<small class="block muted">{{ number_format($submission->size / 1024, 1) }} KB</small>
</td>
<td>{{ $submission->updated_at->format('H:i · d/m/Y') }}</td>
<td class="align-right">
<a class="button secondary small-button" href="{{ route('submissions.download', $submission) }}">Tải bài làm ↓</a>
</td>
</tr>@empty<tr>
<td colspan="4">
<div class="empty-state">
<span>▤</span>
<h3>Chưa có bài nộp</h3>
<p>Bài làm của sinh viên sẽ xuất hiện tại đây.</p>
</div>
</td>
</tr>@endforelse</tbody>
</table>
</div>{{ $submissions->links() }}</section>
@endsection
