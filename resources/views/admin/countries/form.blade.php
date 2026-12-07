@extends('admin.layouts.panel')
@section('title', $country->exists ? 'Изменить страну' : 'Добавить страну')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('admin.countries.index') }}">← Все страны</a><h1>@yield('title')</h1></div></div>
<form class="card editor" method="POST" action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
    @csrf @if($country->exists) @method('PUT') @endif
    <x-admin.input name="name" label="Название страны" :value="$country->name" maxlength="50" required autofocus />
    <div class="form-actions"><button class="button accent" type="submit">Сохранить страну</button><a class="button secondary" href="{{ route('admin.countries.index') }}">Отмена</a></div>
</form>
@endsection
