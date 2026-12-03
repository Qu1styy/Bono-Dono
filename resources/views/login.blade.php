@extends('layouts.app')

@section('title', 'Войти')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/login.css') }}">
@endpush

@section('content')
    <form class="login" action="{{ route('login.post') }}" method="POST">
        @csrf
        <p class="login_name">Войти на сайт</p>
        <p class="login_text">Войдите в Bono-dono для доступа к своему профилю</p>

        <label for="login"></label>
        <input class="login_form_input" placeholder="Логин или Email" id="login" name="email" maxlength="255" type="text" value="{{ old('email') }}" required>

        <label for="password"></label>
        <input class="login_form_input" placeholder="Пароль" id="password" name="password" maxlength="255" type="password" required>

        <button type="submit" class="login_button" style="border: none; cursor: pointer; font-family: inherit;">
            Войти
        </button>

        <a class="login_reg" href="{{ route('register') }}">Ещё нет аккаунта? Зарегистрироваться</a>
    </form>
@endsection
