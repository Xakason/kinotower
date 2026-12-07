@if($paginator->hasPages())
<nav class="pagination" aria-label="Пагинация">
    @if($paginator->onFirstPage())<span class="disabled">← Назад</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Назад</a>@endif
    <span>Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>
    @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Далее →</a>@else<span class="disabled">Далее →</span>@endif
</nav>
@endif
