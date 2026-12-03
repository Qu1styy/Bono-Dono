@extends('layouts.app')

@section('title', 'Корзина — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/basket.css') }}">
    <style>
        .modal_overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.4);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal_box {
            background: white;
            border: 1px solid #d9d9d9;
            border-radius: 15px;
            width: 90%;
            max-width: 480px;
            padding: 30px;
            box-sizing: border-box;
            position: relative;
        }
        .modal_close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #888;
        }
        .modal_input {
            width: 100%;
            height: 44px;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            margin-bottom: 12px;
            box-sizing: border-box;
            outline: none;
        }
        .modal_radio_group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .modal_radio_label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Корзина</div>
    </section>

    <section class="basket">
        <div class="basket_items">
            @forelse($items as $item)
                <div class="basket_item">
                    <div class="basket_item_info">
                        <img class="basket_item_img" src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                        <div>
                            <p class="basket_item_title">{{ $item->title }}</p>
                            <p class="basket_item_subtitle">{{ $item->subtitle ?: 'Подарочный сертификат' }}</p>
                        </div>
                    </div>
                    <div class="basket_item_actions">
                        <p class="basket_item_price">{{ number_format($item->subtotal, 0, '', ' ') }} ₽</p>
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="basket_item_remove" style="background: none; border: 1px solid #d9d9d9; cursor: pointer; font-family: inherit;">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="basket_item" style="justify-content: center; padding: 40px;">
                    <p style="color: #8B8B8B;">В вашей корзине пока пусто.</p>
                </div>
            @endforelse
        </div>

        <div class="basket_summary">
            <p class="basket_summary_title">Ваш заказ</p>
            <div class="basket_summary_row">
                <p>Товары ({{ count($items) }})</p>
                <p>{{ number_format($total, 0, '', ' ') }} ₽</p>
            </div>
            <div class="basket_summary_row">
                <p>Скидка по акции</p>
                <p>-{{ number_format($discountAmount, 0, '', ' ') }} ₽</p>
            </div>

            <form action="{{ route('cart.promo') }}" method="POST" style="margin: 0;">
                @csrf
                <label for="promo_code"></label>
                <input class="basket_summary_input" id="promo_code" name="promo_code" required maxlength="50" data-format="code" type="text" placeholder="Промокод (BONO15)" value="{{ $appliedPromo['code'] ?? '' }}" onchange="this.form.requestSubmit()">
            </form>

            <div class="basket_summary_total">
                <p>Итого</p>
                <p class="basket_summary_total_price">{{ number_format($finalTotal, 0, '', ' ') }} ₽</p>
            </div>

            @if(count($items) > 0)
                <button type="button" class="basket_summary_button" onclick="document.getElementById('checkout_modal').style.display = 'flex';" style="cursor: pointer; font-family: inherit;">
                    Оформить заказ
                </button>
            @else
                <a class="basket_summary_button" href="{{ route('catalog') }}">
                    Выбрать подарки
                </a>
            @endif
        </div>
    </section>

    <div class="modal_overlay" id="checkout_modal">
        <div class="modal_box">
            <button class="modal_close" onclick="document.getElementById('checkout_modal').style.display = 'none';">✕</button>
            <h3 style="font-size: 20px; margin-bottom: 20px;">Оформление заказа</h3>

            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <input class="modal_input" type="text" name="customer_name" maxlength="255" placeholder="Имя получателя *" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                <input class="modal_input" type="tel" name="customer_phone" maxlength="30" data-format="delivery-phone" placeholder="Телефон *" value="{{ Auth::check() ? Auth::user()->phone : '' }}" required>
                <input class="modal_input" type="email" name="customer_email" maxlength="255" placeholder="Email для получения *" value="{{ Auth::check() ? Auth::user()->email : '' }}" required>

                <div class="modal_radio_group">
                    <label class="modal_radio_label">
                        <input type="radio" name="certificate_type" value="electronic" checked onchange="document.getElementById('delivery_address_box').style.display = 'none';">
                        <span>Электронный сертификат (на Email)</span>
                    </label>
                    <label class="modal_radio_label">
                        <input type="radio" name="certificate_type" value="gift_box" onchange="document.getElementById('delivery_address_box').style.display = 'block';">
                        <span>В подарочной коробке (курьером)</span>
                    </label>
                </div>

                <div id="delivery_address_box" style="display: none;">
                    <input class="modal_input" type="text" name="delivery_address" maxlength="500" placeholder="Адрес доставки (город, улица, дом)">
                </div>

                @auth
                    @if(Auth::user()->bonus_balance > 0)
                        <label class="bonus_checkout_option">
                            <input type="checkbox" name="use_bonuses" value="1">
                            <span>Списать бонусы (доступно: {{ number_format(Auth::user()->bonus_balance, 0, '', ' ') }})</span>
                        </label>
                    @endif
                @endauth

                <button type="submit" class="basket_summary_button" style="cursor: pointer; font-family: inherit; margin-top: 10px;">
                    Подтвердить и оплатить ({{ number_format($finalTotal, 0, '', ' ') }} ₽)
                </button>
            </form>
        </div>
    </div>
@endsection
