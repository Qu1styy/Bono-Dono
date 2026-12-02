@extends('layouts.app')

@section('title', 'Меню — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/menu.css') }}">
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Меню</div>
    </section>

    <section class="menu_page">
        <a class="menu_page_link" href="{{ route('home') }}">Главная</a>
        <a class="menu_page_link" href="{{ route('catalog') }}">Каталог впечатлений</a>
        <a class="menu_page_link" href="{{ route('news') }}">Новости и акции</a>
        <a class="menu_page_link" href="{{ route('basket') }}">Корзина</a>
        <a class="menu_page_link" href="{{ route('profil') }}">Личный кабинет</a>
        <a class="menu_page_link" href="{{ route('city') }}">Выбор города ({{ session('selected_city', 'Томск') }})</a>
        @guest
            <a class="menu_page_link" href="{{ route('login') }}">Войти</a>
            <a class="menu_page_link" href="{{ route('register') }}">Регистрация</a>
        @else
            @if(Auth::user()->is_admin)
                <a class="menu_page_link" href="{{ route('admin.index') }}" style="color: #FEBA00; font-weight: bold;">Панель администратора</a>
            @endif
        @endguest
        <a class="menu_page_link" href="tel:+78002503362">Позвонить в поддержку</a>
    </section>
@endsection
