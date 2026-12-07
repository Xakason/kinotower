@extends('admin.layouts.panel')
@section('title', 'Оценки')
@section('content')
<div class="page-heading"><div><span class="eyebrow muted">АКТИВНОСТЬ ЗРИТЕЛЕЙ</span><h1>Оценки фильмов</h1><p class="muted">Все оценки кинотеатра · {{ $ratings->total() }} найдено</p></div></div>
@include('admin.partials.film-filter', ['action' => route('admin.ratings.index')])
<section class="card"><div class="table-scroll"><table><thead><tr><th>Фильм</th><th>Пользователь</th><th>Оценка</th><th>Дата</th><th>Действия</th></tr></thead><tbody>
@forelse($ratings as $rating)<tr><td>@if($rating->film && !$rating->film->trashed())<a class="record-link" href="{{ route('admin.films.show', $rating->film) }}">{{ $rating->film->name }}</a>@else<strong>{{ $rating->film?->name ?? 'Фильм недоступен' }} (удалён)</strong>@endif</td><td>{{ $rating->user?->name ?? 'Пользователь недоступен' }}{{ $rating->user?->trashed() ? ' (удалён)' : '' }}</td><td><span class="rating-score">☆ {{ $rating->ball }}</span></td><td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
<td><x-admin.delete :action="route('admin.ratings.destroy', $rating)" message="Удалить эту оценку?" /></td></tr>
@empty<tr><td colspan="5" class="empty-state">Оценок пока нет.</td></tr>@endforelse
</tbody></table></div>{{ $ratings->links('admin.partials.pagination') }}</section>
@endsection
