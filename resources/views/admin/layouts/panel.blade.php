@extends('admin.layouts.app')
@section('body')
<div class="admin-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-icon">K</span> kinotower<span class="brand-dot">.</span></a>
        <span class="nav-caption">РАБОЧЕЕ ПРОСТРАНСТВО</span>
        <nav aria-label="Разделы админки">
            @foreach(['dashboard' => ['◫', 'Обзор'], 'films.index' => ['▷', 'Фильмы'], 'categories.index' => ['▤', 'Жанры'], 'countries.index' => ['◎', 'Страны'], 'users.index' => ['♙', 'Пользователи'], 'reviews.index' => ['☷', 'Отзывы'], 'ratings.index' => ['☆', 'Оценки']] as $route => [$icon, $label])
                <a href="{{ route('admin.'.$route) }}" @class(['active' => request()->routeIs('admin.'.(str_contains($route, '.') ? explode('.', $route)[0].'.*' : $route))])>
                    <span aria-hidden="true">{{ $icon }}</span><span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
        <div class="sidebar-footer"><span class="status-dot"></span> Панель администратора<small>Laravel {{ app()->version() }}</small></div>
    </aside>
    <div class="workspace">
        <header class="topbar">
            <span>Рабочее пространство <span class="slash">/</span> <strong>@yield('title', 'Обзор')</strong></span>
            <div class="account">
                <span class="avatar">{{ mb_substr(auth('admin')->user()->name, 0, 1) }}</span>
                <span>{{ auth('admin')->user()->name }}<small>Администратор</small></span>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="logout" type="submit">Выйти ↗</button></form>
            </div>
        </header>
        <main class="content">
            @if(session('success'))<div class="notice" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="alert" role="alert"><strong>Проверьте введённые данные</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
            <footer class="page-footer">© {{ date('Y') }} Kinotower <span>Управление онлайн-кинотеатром</span></footer>
        </main>
    </div>
</div>
@endsection
