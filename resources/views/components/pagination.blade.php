@if ($paginator->hasPages())<nav class="pagination" aria-label="Phân trang">
<span>Trang {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
<div>@if($paginator->onFirstPage())<span class="button secondary small-button disabled">← Trước</span>@else<a class="button secondary small-button" href="{{ $paginator->previousPageUrl() }}" rel="prev">← Trước</a>@endif @if($paginator->hasMorePages())<a class="button secondary small-button" href="{{ $paginator->nextPageUrl() }}" rel="next">Sau →</a>@else<span class="button secondary small-button disabled">Sau →</span>@endif</div>
</nav>@endif
