@extends('admin.layouts.panel')
@section('title', 'Пользователи')
@section('content')
<div class="page-heading"><div><span class="eyebrow muted">АУДИТОРИЯ</span><h1>Пользователи</h1><p class="muted">Зрители кинотеатра · {{ $users->total() }} найдено</p></div></div>
<div class="tabs" aria-label="Статус пользователей">@foreach(['active' => 'Активные', 'deleted' => 'Удалённые', 'all' => 'Все'] as $value => $label)<a @class(['selected' => $status === $value]) href="{{ route('admin.users.index', ['status' => $value]) }}">{{ $label }}</a>@endforeach</div>
<section class="card"><div class="table-scroll"><table><thead><tr><th>Пользователь</th><th>Пол</th><th>Дата регистрации</th><th>Статус</th><th>Действия</th></tr></thead><tbody>
@forelse($users as $user)<tr><td><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></td><td>{{ $user->gender?->name ?? 'Не указан' }}</td><td>{{ $user->created_at?->format('d.m.Y') }}</td><td><span class="badge {{ $user->trashed() ? 'badge-muted' : 'badge-success' }}">{{ $user->trashed() ? 'Удалён' : 'Активен' }}</span></td>
<td>@if($user->trashed())<form class="inline-form" method="POST" action="{{ route('admin.users.restore', $user) }}">@csrf @method('PATCH')<button class="text-button" type="submit">Восстановить</button></form>@else<x-admin.delete :action="route('admin.users.destroy', $user)" :message="'Удалить пользователя «'.$user->name.'»? Его можно будет восстановить.'" />@endif</td></tr>
@empty<tr><td colspan="5" class="empty-state">В этом разделе пользователей нет.</td></tr>@endforelse
</tbody></table></div>{{ $users->links('admin.partials.pagination') }}</section>
@endsection
