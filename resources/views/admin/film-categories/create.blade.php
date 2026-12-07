@extends('admin.layouts.panel')
@section('title', 'Назначить жанр')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('admin.films.categories.index', $film) }}">← Жанры фильма</a><h1>Назначить жанр</h1><p class="muted">{{ $film->name }}</p></div></div>
<section class="card editor">
@if($categories->isEmpty())
    <h2>Нет доступных жанров</h2><p class="muted">Все существующие жанры уже назначены или справочник пуст.</p><a class="button accent" href="{{ route('admin.categories.create') }}">Создать жанр</a>
@else
<form method="POST" action="{{ route('admin.films.categories.store', $film) }}">@csrf
    <div class="field"><label for="category_id">Жанр</label><select id="category_id" name="category_id" required><option value="">Выберите жанр</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
    <div class="form-actions"><button type="submit" class="button accent">Назначить жанр</button><a class="button secondary" href="{{ route('admin.films.categories.index', $film) }}">Отмена</a></div>
</form>
@endif
</section>
@endsection
