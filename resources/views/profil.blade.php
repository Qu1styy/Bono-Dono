@extends('layouts.app')

@section('title', 'Личный профиль')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/profil.css') }}">
@endpush

@section('content')
    <form id="profile_update_form" action="{{ route('profil.update') }}" method="POST" hidden>
        @csrf
    </form>

    <section class="profile">
        <div class="title_block">
            <h1 class="title_block_title">Личный кабинет</h1>
        </div>

        <div class="profile_details_block">
            <div class="profile_details_block_item">
                <h2 class="profile_details_block_name">Имя и фамилия</h2>
                <div class="profile_details_block_info">
                    <label for="name_input" class="form_label">
                        <input form="profile_update_form" name="name" minlength="2" maxlength="255" data-format="name" placeholder="Имя" type="text" id="name_input" class="form_label_input" value="{{ old('name', $user->name) }}" required>
                    </label>
                    <label for="lastname_input" class="form_label">
                        <input form="profile_update_form" name="last_name" minlength="2" maxlength="255" data-format="name" placeholder="Фамилия" type="text" id="lastname_input" class="form_label_input" value="{{ old('last_name', $user->last_name) }}">
                    </label>
                </div>
            </div>

            <div class="profile_details_block_item">
                <h2 class="profile_details_block_name">Контакты</h2>
                <div class="profile_details_block_info">
                    <label for="email_input" class="form_label">
                        <input form="profile_update_form" name="email" maxlength="255" placeholder="Email" type="email" id="email_input" class="form_label_input" value="{{ old('email', $user->email) }}" required>
                    </label>
                    <label for="telephone_input" class="form_label">
                        <input form="profile_update_form" name="phone" maxlength="20" data-format="phone" placeholder="Телефон" type="tel" id="telephone_input" class="form_label_input" value="{{ old('phone', $user->phone) }}">
                    </label>
                </div>
            </div>

            <div class="profile_details_block_item profile_details_block_item_bonus">
                <h2 class="profile_details_block_name">Бонусы</h2>
                <div class="profile_details_block_info">
                    <h3 class="profile_details_block_info_title">{{ number_format($user->bonus_balance, 0, '', ' ') }} бонусов</h3>
                    <p class="profile_details_block_text">Копите 5% с покупок или введите подарочный код</p>
                    <form action="{{ route('profil.bonus') }}" method="POST" class="profile_bonus_form">
                        @csrf
                        <input class="form_label_input profile_bonus_input" type="text" name="bonus_code" maxlength="50" data-format="code" placeholder="Код (BONUS500)" required>
                        <button type="submit" class="button profile_bonus_button">+</button>
                    </form>
                </div>
            </div>

            <div class="password_change_block_container">
                <div class="title_block title_block_sub">
                    <h2 class="title_block_heading">Изменить пароль</h2>
                </div>
                <form action="{{ route('profil.password') }}" method="POST" class="password_change_block_form_wrapper">
                    @csrf
                    <label for="old_password" class="form_label form_label_password">
                        <input placeholder="Введите текущий пароль" type="password" id="old_password" name="old_password" maxlength="255" class="form_label_input" required>
                    </label>
                    <button type="submit" id="change_password_desktop" class="form_label form_label_button desktop form_label_input form_label_input_button profile_submit_button">
                        Сменить пароль
                    </button>
                    <label for="new_password" class="form_label form_label_password">
                        <input placeholder="Введите новый пароль" type="password" id="new_password" name="new_password" minlength="8" maxlength="255" data-format="password" class="form_label_input" required>
                    </label>
                    <label for="new_rel_password" class="form_label form_label_password">
                        <input placeholder="Повторите пароль" type="password" id="new_rel_password" name="new_rel_password" maxlength="255" data-matches="new_password" class="form_label_input" required>
                    </label>
                    <button type="submit" id="change_password_mobile" class="form_label form_label_button mobile form_label_input form_label_input_button profile_submit_button">
                        Сменить пароль
                    </button>
                </form>
            </div>

            <div class="profile_details_block_item profile_account_actions">
                <button form="profile_update_form" type="submit" class="form_label form_label_button desktop form_label_input form_label_input_button profile_save_button">
                    Сохранить данные
                </button>
                <form action="{{ route('logout') }}" method="POST" class="profile_logout_form">
                    @csrf
                    <button type="submit" class="button profile_logout_button">
                        Выйти из аккаунта
                    </button>
                </form>
            </div>
        </div>

        @if($orders->isNotEmpty())
            <div class="profile_extra_block">
                <h2 class="profile_orders_heading">История заказов</h2>
                <div class="profile_orders_scroll">
                    <table class="orders_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Город</th>
                                <th>Впечатления</th>
                                <th>Формат</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $o)
                                <tr>
                                    <td><strong>{{ $o->id }}</strong></td>
                                    <td>{{ $o->city }}</td>
                                    <td>
                                        @foreach($o->items as $it)
                                            {{ $it->product->title ?? 'Товар' }} ({{ $it->quantity }} шт.)@if(!$loop->last), @endif
                                        @endforeach
                                    </td>
                                    <td>{{ $o->certificate_type === 'gift_box' ? 'Подарочный бокс' : 'Электронный' }}</td>
                                    <td><strong class="profile_order_total">{{ number_format($o->total_price, 0, '', ' ') }} ₽</strong></td>
                                    <td>
                                        <span class="profile_order_status">
                                            {{ $o->status === 'new' ? 'Новый' : ($o->status === 'completed' ? 'Выполнен' : $o->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($wishlists->isNotEmpty())
            <div class="profile_extra_block">
                <h2 class="profile_wishlist_heading">Избранные подарки</h2>
                <div class="profile_wishlist_grid">
                    @foreach($wishlists as $w)
                        @if($w->product)
                            <div class="profile_wishlist_item">
                                <a href="{{ route('product', $w->product->slug) }}">
                                    <img src="{{ asset($w->product->image) }}" alt="" class="profile_wishlist_image">
                                    <p class="profile_wishlist_title">{{ $w->product->title }}</p>
                                </a>
                                <p class="profile_wishlist_price">{{ number_format($w->product->price, 0, '', ' ') }} ₽</p>
                                <a class="catalog_card_button profile_wishlist_link" href="{{ route('product', $w->product->slug) }}">Подробнее</a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
