@extends('admin.layouts.app')
@section('title', 'Вход')
@section('body')
<main class="login-shell">
<section class="login-story"><a class="brand" href="{{ url('/') }}"><span class="brand-icon">K</span> kinotower<span class="brand-dot">.</span></a>
<div><span class="eyebrow">ПАНЕЛЬ УПРАВЛЕНИЯ</span><h1>Большое кино.<br><span>Под вашим<br>контролем.</span></h1><p>Единое пространство для каталога фильмов,<br>зрителей и новых историй.</p></div>
<small>© {{ date('Y') }} Kinotower · Онлайн-кинотеатр</small></section>
<section class="login-panel"><div class="login-card"><span class="eyebrow muted">ДОБРО ПОЖАЛОВАТЬ</span><h2>Вход в админку</h2><p class="muted">Используйте учётную запись администратора.</p>
@if($errors->any())<div class="alert" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.login.store') }}">@csrf
<label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@kinotower.test" @error('email') aria-invalid="true" @enderror>
<label for="password">Пароль</label><div class="password-field"><input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Введите пароль"><button type="button" class="password-toggle" aria-controls="password" aria-label="Показать пароль">Показать</button></div>
<label class="checkbox"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Запомнить меня</label>
<button class="button primary" type="submit">Войти в панель <span>→</span></button>
</form><p class="login-note">Доступ только для администраторов сервиса.</p></div></section>
</main>
@endsection
