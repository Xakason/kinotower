@extends('admin.layouts.panel')
@section('title', $film->exists ? 'Изменить фильм' : 'Добавить фильм')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('admin.films.index') }}">← Все фильмы</a><h1>@yield('title')</h1></div></div>
<form class="card editor wide" method="POST" action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
    @csrf @if($film->exists) @method('PUT') @endif
    <h2>Основная информация</h2>
    <x-admin.input name="name" label="Название фильма" :value="$film->name" maxlength="150" required autofocus />
    <div class="form-grid">
        <div class="field"><label for="country_id">Страна производства</label><select id="country_id" name="country_id" required><option value="">Выберите страну</option>@foreach($countries as $country)<option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>{{ $country->name }}</option>@endforeach</select>@if($countries->isEmpty())<small class="field-hint"><a href="{{ route('admin.countries.create') }}">Сначала добавьте страну.</a></small>@endif</div>
        <x-admin.input name="year_of_issue" type="number" label="Год выпуска" :value="$film->year_of_issue" min="1901" max="2155" required />
        <x-admin.input name="duration" type="number" label="Длительность, минут" :value="$film->duration" min="1" max="65535" required />
        <div class="field"><label for="age">Возрастной рейтинг</label><select id="age" name="age" required>@foreach([0,6,12,16,18] as $age)<option value="{{ $age }}" @selected((string) old('age', $film->age ?? 0) === (string) $age)>{{ $age }}+</option>@endforeach</select></div>
    </div>
    <h2 class="form-section">Ссылки и материалы</h2>
    <x-admin.input name="link_video" type="url" label="Ссылка на видео" :value="$film->link_video" maxlength="255" placeholder="https://example.com/film.mp4" required hint="Обязательная ссылка HTTP или HTTPS." />
    <x-admin.input name="link_img" type="url" label="Ссылка на постер" :value="$film->link_img" maxlength="255" placeholder="https://example.com/poster.jpg" />
    <x-admin.input name="link_kinopoisk" type="url" label="Ссылка на Кинопоиск" :value="$film->link_kinopoisk" maxlength="255" placeholder="https://www.kinopoisk.ru/film/..." />
    <p class="field-hint">Жанры назначаются на отдельной странице после сохранения фильма.</p>
    <div class="form-actions"><button class="button accent" type="submit">Сохранить фильм</button><a class="button secondary" href="{{ route('admin.films.index') }}">Отмена</a></div>
</form>
@endsection
