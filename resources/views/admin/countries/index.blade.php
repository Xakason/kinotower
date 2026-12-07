@extends('admin.layouts.panel')
@section('title', 'Страны')
@section('content')
<div class="page-heading"><div><span class="eyebrow muted">СПРАВОЧНИК</span><h1>Страны производства</h1><p class="muted">Управление странами каталога · {{ $countries->total() }} всего</p></div><a class="button accent" href="{{ route('admin.countries.create') }}">+ Добавить страну</a></div>
<section class="card"><div class="table-scroll"><table>
<thead><tr><th>Название</th><th>Фильмов</th><th>Действия</th></tr></thead>
<tbody>@forelse($countries as $country)
<tr><td><strong>{{ $country->name }}</strong></td><td>{{ $country->films_count }}</td><td><div class="actions"><a href="{{ route('admin.countries.edit', $country) }}">Изменить</a><x-admin.delete :action="route('admin.countries.destroy', $country)" :message="'Удалить страну «'.$country->name.'»?'" /></div></td></tr>
@empty<tr><td colspan="3" class="empty-state">Страны ещё не добавлены.</td></tr>@endforelse</tbody>
</table></div>{{ $countries->links('admin.partials.pagination') }}</section>
@endsection
