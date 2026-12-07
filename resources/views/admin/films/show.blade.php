@extends('admin.layouts.panel')
@section('title', 'Карточка фильма')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('admin.films.index') }}">← Все фильмы</a><h1>{{ $film->name }}</h1><p class="muted">{{ $film->year_of_issue }} · {{ $film->country?->name }} · {{ $film->duration }} мин. · {{ $film->age }}+</p></div><a class="button accent" href="{{ route('admin.films.edit', $film) }}">Изменить фильм</a></div>
<section class="card film-details">
    <div class="film-cover"><span aria-hidden="true">▷</span><small>КАРТОЧКА ФИЛЬМА</small></div>
    <div class="film-info"><h2>Информация о фильме</h2>
        <dl class="details-list"><dt>Страна</dt><dd>{{ $film->country?->name }}</dd><dt>Жанры</dt><dd>{{ $film->categories->pluck('name')->join(', ') ?: 'Не назначены' }}</dd>
        <dt>Средняя оценка</dt><dd>{{ $film->ratings_avg_ball !== null ? number_format($film->ratings_avg_ball, 1, ',', ' ') : 'Пока нет оценок' }}</dd>
        <dt>Отзывы</dt><dd>{{ $film->reviews_count }}</dd><dt>Оценки</dt><dd>{{ $film->ratings_count }}</dd></dl>
        <div class="actions material-links"><a href="{{ $film->link_video }}" target="_blank" rel="noopener noreferrer">Открыть видео ↗</a>
        @if($film->link_img)<a href="{{ $film->link_img }}" target="_blank" rel="noopener noreferrer">Постер ↗</a>@endif
        @if($film->link_kinopoisk)<a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener noreferrer">Кинопоиск ↗</a>@endif</div>
    </div>
</section>
<div class="detail-links"><a class="card" href="{{ route('admin.films.categories.index', $film) }}"><span>▤</span><h2>Жанры фильма</h2><p class="muted">Назначить или убрать жанр →</p></a><a class="card" href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}"><span>☷</span><h2>Отзывы</h2><p class="muted">Просмотреть и одобрить →</p></a><a class="card" href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}"><span>☆</span><h2>Оценки</h2><p class="muted">Просмотреть оценки →</p></a></div>
<div class="card editor"><h2>Удаление фильма</h2><p class="muted">Фильм будет скрыт из каталога. Его отзывы и оценки сохранятся.</p><x-admin.delete :action="route('admin.films.destroy', $film)" :message="'Удалить фильм «'.$film->name.'»?'" label="Удалить фильм" /></div>
@endsection
