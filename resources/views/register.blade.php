@extends('layouts.app')

@section('title', 'Регистрация')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/register.css') }}">
@endpush

@section('content')
    <form class="register" action="{{ route('register.post') }}" method="POST">
        @csrf
        <p class="register_name">Зарегистрироваться </p>
        <p class="register_text">Зарегистрируйся в Bono-Dono для доступа к своему профилю</p>

        <label for="name"></label>
        <input class="register_form_input" placeholder="Имя" id="name" name="name" minlength="2" maxlength="255" data-format="name" type="text" value="{{ old('name') }}" required>
        <label for="first_name"></label>
        <input class="register_form_input" placeholder="Фамилия" id="first_name" name="first_name" minlength="2" maxlength="255" data-format="name" type="text" value="{{ old('first_name') }}">
        <label for="email"></label>
        <input class="register_form_input" placeholder="Email" id="email" name="email" maxlength="255" type="email" value="{{ old('email') }}" required>
        <label for="phone"></label>
        <input class="register_form_input" placeholder="Телефон" id="phone" name="phone" maxlength="20" data-format="phone" type="tel" value="{{ old('phone') }}">
        <label for="password"></label>
        <input class="register_form_input" placeholder="Пароль" id="password" name="password" maxlength="255" data-format="password" type="password" minlength="8" required>
        <input class="register_form_input" placeholder="Повторите пароль" id="password_confirmation" name="password_confirmation" maxlength="255" data-matches="password" type="password" minlength="8" required>

        <button type="submit" class="register_button" style="border: none; cursor: pointer; font-family: inherit;">
            Зарегистрироваться
        </button>

        <a class="register_reg" href="{{ route('login') }}"> Уже есть аккаунт? Войти</a>
    </form>
@endsection
