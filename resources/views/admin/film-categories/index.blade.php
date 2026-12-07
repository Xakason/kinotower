@extends('admin.layouts.panel')
@section('title', 'Жанры фильма')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('admin.films.show', $film) }}">← Карточка фильма</a><h1>Жанры фильма</h1><p class="muted">{{ $film->name }}</p></div><a class="button accent" href="{{ route('admin.films.categories.create', $film) }}">+ Назначить жанр</a></div>
<section class="card"><div class="table-scroll"><table><thead><tr><th>Жанр</th><th>Действия</th></tr></thead><tbody>
@forelse($categories as $category)<tr><td><strong>{{ $category->name }}</strong></td><td><x-admin.delete :action="route('admin.films.categories.destroy', [$film, $category])" label="Убрать у фильма" :message="'Убрать жанр «'.$category->name.'» у этого фильма?'" /></td></tr>
@empty<tr><td colspan="2" class="empty-state">У фильма пока нет жанров.</td></tr>@endforelse
</tbody></table></div>{{ $categories->links('admin.partials.pagination') }}</section>
@endsection
