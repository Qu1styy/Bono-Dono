@extends('layouts.app')

@section('title', 'Личный профиль')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/profil.css') }}">
    <style>
        .profile_extra_block {
            border: 1px solid #d9d9d9;
            border-radius: 15px;
            padding: 25px;
            box-sizing: border-box;
            background: #fff;
        }
        .orders_table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 15px;
        }
        .orders_table th, .orders_table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .orders_table th {
            color: #8B8B8B;
            font-weight: normal;
        }
    </style>
@endpush

@section('content')
    <!-- Скрытая форма обновления профиля -->
    <form id="profile_update_form" action="{{ route('profil.update') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <section class="profile">
        <div class="title_block">
            <h1 class="title_block_title">Личный кабинет</h1>
        </div>

        <div class="profile_details_block">
            <!-- 1. Имя и фамилия -->
            <div class="profile_details_block_item">
                <h2 class="profile_details_block_name">Имя и фамилия</h2>
                <div class="profile_details_block_info">
                    <label for="name_input" class="form_label">
                        <input form="profile_update_form" name="name" placeholder="Имя" type="text" id="name_input" class="form_label_input" value="{{ old('name', $user->name) }}" required>
                    </label>
                    <label for="lastname_input" class="form_label">
                        <input form="profile_update_form" name="last_name" placeholder="Фамилия" type="text" id="lastname_input" class="form_label_input" value="{{ old('last_name', $user->last_name) }}">
                    </label>
                </div>
            </div>

            <!-- 2. Контакты -->
            <div class="profile_details_block_item">
                <h2 class="profile_details_block_name">Контакты</h2>
                <div class="profile_details_block_info">
                    <label for="email_input" class="form_label">
                        <input form="profile_update_form" name="email" placeholder="Email" type="email" id="email_input" class="form_label_input" value="{{ old('email', $user->email) }}" required>
                    </label>
                    <label for="telephone_input" class="form_label">
                        <input form="profile_update_form" name="phone" placeholder="Телефон" type="tel" id="telephone_input" class="form_label_input" value="{{ old('phone', $user->phone) }}">
                    </label>
                </div>
            </div>

            <!-- 3. Бонусы -->
            <div class="profile_details_block_item profile_details_block_item_bonus">
                <h2 class="profile_details_block_name">Бонусы</h2>
                <div class="profile_details_block_info">
                    <h3 class="profile_details_block_info_title">{{ number_format($user->bonus_balance, 0, '', ' ') }} бонусов</h3>
                    <p class="profile_details_block_text">Копите 5% с покупок или введите подарочный код</p>
                    <form action="{{ route('profil.bonus') }}" method="POST" style="display: flex; gap: 8px; margin-top: 5px;">
                        @csrf
                        <input class="form_label_input" type="text" name="bonus_code" placeholder="Код (BONUS500)" style="height: 38px; font-size: 13px;" required>
                        <button type="submit" class="button" style="height: 38px; width: 42px; flex-shrink: 0; font-size: 13px; font-weight: bold;">+</button>
                    </form>
                </div>
            </div>

            <!-- 4. Смена пароля (span 2) -->
            <div class="password_change_block_container">
                <div class="title_block title_block_sub">
                    <h2 class="title_block_heading">Изменить пароль</h2>
                </div>
                <form action="{{ route('profil.password') }}" method="POST" class="password_change_block_form_wrapper">
                    @csrf
                    <label for="old_password" class="form_label form_label_password">
                        <input placeholder="Введите текущий пароль" type="password" id="old_password" name="old_password" class="form_label_input" required>
                    </label>
                    <button type="submit" id="change_password_desktop" class="form_label form_label_button desktop form_label_input form_label_input_button" style="border: none;">
                        Сменить пароль
                    </button>
                    <label for="new_password" class="form_label form_label_password">
                        <input placeholder="Введите новый пароль" type="password" id="new_password" name="new_password" class="form_label_input" required>
                    </label>
                    <label for="new_rel_password" class="form_label form_label_password">
                        <input placeholder="Повторите пароль" type="password" id="new_rel_password" name="new_rel_password" class="form_label_input" required>
                    </label>
                    <button type="submit" id="change_password_mobile" class="form_label form_label_button mobile form_label_input form_label_input_button" style="border: none;">
                        Сменить пароль
                    </button>
                </form>
            </div>

            <!-- 5. Действия аккаунта (3-я колонка 2-й строки) -->
            <div class="profile_details_block_item" style="justify-content: center; gap: 15px;">
                <button form="profile_update_form" type="submit" class="form_label form_label_button desktop form_label_input form_label_input_button" style="border: none; width: 100%;">
                    Сохранить данные
                </button>
                <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                    @csrf
                    <button type="submit" class="button" style="width: 100%; height: 45px; border-radius: 15px; font-size: 14px; font-weight: bold; border: 1px solid #d9d9d9;">
                        Выйти из аккаунта
                    </button>
                </form>
            </div>
        </div>

        <!-- История заказов -->
        @if($orders->isNotEmpty())
            <div class="profile_extra_block">
                <h2 style="font-size: 20px; text-align: center; margin-bottom: 10px;">История заказов</h2>
                <div style="overflow-x: auto;">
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
                                    <td><strong style="color: #FEBA00;">{{ number_format($o->total_price, 0, '', ' ') }} ₽</strong></td>
                                    <td>
                                        <span style="font-size: 12px; padding: 3px 8px; border-radius: 6px; border: 1px solid #d9d9d9;">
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

        <!-- Избранные впечатления -->
        @if($wishlists->isNotEmpty())
            <div class="profile_extra_block">
                <h2 style="font-size: 20px; text-align: center; margin-bottom: 20px;">Избранные подарки</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
                    @foreach($wishlists as $w)
                        @if($w->product)
                            <div style="border: 1px solid #d9d9d9; border-radius: 15px; padding: 15px; text-align: center;">
                                <a href="{{ route('product', $w->product->slug) }}">
                                    <img src="{{ asset($w->product->image) }}" alt="" style="width: 100%; height: 120px; object-fit: cover; border-radius: 10px; margin-bottom: 8px;">
                                    <p style="font-weight: bold; font-size: 14px; margin-bottom: 5px;">{{ $w->product->title }}</p>
                                </a>
                                <p style="color: #FEBA00; font-weight: bold; margin-bottom: 8px;">{{ number_format($w->product->price, 0, '', ' ') }} ₽</p>
                                <a class="catalog_card_button" href="{{ route('product', $w->product->slug) }}" style="display: inline-block; padding: 6px 16px; font-size: 12px;">Подробнее</a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
