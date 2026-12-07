@extends('admin.layouts.panel')
@section('title', 'Фильмы')
@section('content')
<div class="page-heading"><div><span class="eyebrow muted">КАТАЛОГ</span><h1>Фильмы</h1><p class="muted">Все истории вашего кинотеатра · {{ $films->total() }} найдено</p></div><a class="button accent" href="{{ route('admin.films.create') }}">+ Добавить фильм</a></div>
<form class="filters card" method="GET" action="{{ route('admin.films.index') }}">
    <div class="field"><label for="country_id">Страна</label><select id="country_id" name="country_id"><option value="">Все страны</option>@foreach($countries as $country)<option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>{{ $country->name }}</option>@endforeach</select></div>
    <div class="field"><label for="category_id">Жанр</label><select id="category_id" name="category_id"><option value="">Все жанры</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
    <button class="button accent" type="submit">Применить</button><a class="back-link" href="{{ route('admin.films.index') }}">Сбросить</a>
</form>
<section class="card"><div class="table-scroll"><table>
<thead><tr><th>Фильм</th><th>Страна</th><th>Год</th><th>Длительность</th><th>Действия</th></tr></thead>
<tbody>@forelse($films as $film)<tr>
<td><a class="record-link" href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a><small>{{ $film->categories->pluck('name')->join(', ') ?: 'Без жанра' }} · {{ $film->age }}+</small></td>
<td>{{ $film->country?->name }}</td><td>{{ $film->year_of_issue }}</td><td>{{ $film->duration }} мин.</td>
<td><div class="actions"><a href="{{ route('admin.films.edit', $film) }}">Изменить</a><x-admin.delete :action="route('admin.films.destroy', $film)" :message="'Удалить фильм «'.$film->name.'»?'" /></div></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><h3>Фильмы не найдены</h3><p>Добавьте фильм или измените фильтры.</p></div></td></tr>@endforelse</tbody>
</table></div>{{ $films->links('admin.partials.pagination') }}</section>
@endsection
