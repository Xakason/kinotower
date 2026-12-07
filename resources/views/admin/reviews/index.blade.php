@extends('admin.layouts.panel')
@section('title', 'Отзывы')
@section('content')
<div class="page-heading"><div><span class="eyebrow muted">МОДЕРАЦИЯ</span><h1>Отзывы к фильмам</h1><p class="muted">Проверяйте отзывы зрителей · {{ $reviews->total() }} найдено</p></div></div>
@include('admin.partials.film-filter', ['action' => route('admin.reviews.index')])
<section class="card"><div class="table-scroll"><table><thead><tr><th>Фильм / Автор</th><th>Отзыв</th><th>Статус</th><th>Действия</th></tr></thead><tbody>
@forelse($reviews as $review)<tr><td>@if($review->film && !$review->film->trashed())<a class="record-link" href="{{ route('admin.films.show', $review->film) }}">{{ $review->film->name }}</a>@else<strong>{{ $review->film?->name ?? 'Фильм недоступен' }} (удалён)</strong>@endif<small>{{ $review->user?->name ?? 'Пользователь недоступен' }}{{ $review->user?->trashed() ? ' (удалён)' : '' }}</small><small>{{ $review->created_at?->format('d.m.Y H:i') }}</small></td>
<td class="review-message">{{ $review->message }}</td><td><span class="badge {{ $review->is_approved ? 'badge-success' : 'badge-pending' }}">{{ $review->is_approved ? 'Одобрен' : 'На проверке' }}</span></td>
<td><div class="actions">@unless($review->is_approved)<form class="inline-form" method="POST" action="{{ route('admin.reviews.approved', $review) }}">@csrf @method('PATCH')<button class="text-button" type="submit">Одобрить</button></form>@endunless<x-admin.delete :action="route('admin.reviews.destroy', $review)" message="Удалить этот отзыв?" /></div></td></tr>
@empty<tr><td colspan="4" class="empty-state">Отзывов пока нет.</td></tr>@endforelse
</tbody></table></div>{{ $reviews->links('admin.partials.pagination') }}</section>
@endsection
