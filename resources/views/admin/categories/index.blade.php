@extends('admin.layouts.panel')
@section('title', 'Жанры')
@section('content')
<div class="page-heading"><div><span class="eyebrow muted">СПРАВОЧНИК</span><h1>Жанры фильмов</h1><p class="muted">Категории и их иерархия · {{ $categories->total() }} всего</p></div><a class="button accent" href="{{ route('admin.categories.create') }}">+ Добавить жанр</a></div>
<section class="card"><div class="table-scroll"><table>
<thead><tr><th>Название</th><th>Родительский жанр</th><th>Фильмов</th><th>Действия</th></tr></thead>
<tbody>@forelse($categories as $category)
<tr><td><strong>{{ $category->name }}</strong></td><td>{{ $category->parent?->name ?? '—' }}</td><td>{{ $category->films_count }}</td><td><div class="actions"><a href="{{ route('admin.categories.edit', $category) }}">Изменить</a><x-admin.delete :action="route('admin.categories.destroy', $category)" :message="'Удалить жанр «'.$category->name.'»?'" /></div></td></tr>
@empty<tr><td colspan="4" class="empty-state">Жанры ещё не добавлены.</td></tr>@endforelse</tbody>
</table></div>{{ $categories->links('admin.partials.pagination') }}</section>
@endsection
