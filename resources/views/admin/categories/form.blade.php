@extends('admin.layouts.panel')
@section('title', $category->exists ? 'Изменить жанр' : 'Добавить жанр')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('admin.categories.index') }}">← Все жанры</a><h1>@yield('title')</h1></div></div>
<form class="card editor" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf @if($category->exists) @method('PUT') @endif
    <x-admin.input name="name" label="Название жанра" :value="$category->name" maxlength="150" required autofocus />
    <div class="field"><label for="parent_id">Родительский жанр</label><select id="parent_id" name="parent_id"><option value="">Без родителя</option>@foreach($parents as $parent)<option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>@endforeach</select><small class="field-hint">Необязательно. Используйте для поджанров.</small></div>
    <div class="form-actions"><button class="button accent" type="submit">Сохранить жанр</button><a class="button secondary" href="{{ route('admin.categories.index') }}">Отмена</a></div>
</form>
@endsection
