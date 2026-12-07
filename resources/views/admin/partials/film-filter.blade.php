<form class="filters card" method="GET" action="{{ $action }}">
    <div class="field"><label for="film_id">Фильм</label><select id="film_id" name="film_id"><option value="">Все фильмы</option>@foreach($films as $film)<option value="{{ $film->id }}" @selected(request('film_id') == $film->id)>{{ $film->name }}{{ $film->trashed() ? ' (удалён)' : '' }}</option>@endforeach</select></div>
    <button class="button accent" type="submit">Применить</button><a class="back-link" href="{{ $action }}">Сбросить</a>
</form>
