@extends('layouts.app')

@section('title', 'Корзина — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/basket.css') }}">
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
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="basket_action_form">
                            @csrf
                            <button type="submit" class="basket_item_remove">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="basket_item basket_item_empty">
                    <p class="basket_item_empty_text">В вашей корзине пока пусто.</p>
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

            <form action="{{ route('cart.promo') }}" method="POST" class="basket_promo_form">
                @csrf
                <label for="promo_code"></label>
                <input class="basket_summary_input" id="promo_code" name="promo_code" required maxlength="50" data-format="code" type="text" placeholder="Промокод (BONO15)" value="{{ $appliedPromo['code'] ?? '' }}" onchange="this.form.requestSubmit()">
            </form>

            <div class="basket_summary_total">
                <p>Итого</p>
                <p class="basket_summary_total_price">{{ number_format($finalTotal, 0, '', ' ') }} ₽</p>
            </div>

            @if(count($items) > 0)
                <button type="button" class="basket_summary_button" onclick="document.getElementById('checkout_modal').classList.add('modal_overlay_open');">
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
            <button class="modal_close" onclick="document.getElementById('checkout_modal').classList.remove('modal_overlay_open');">✕</button>
            <h3 class="modal_heading">Оформление заказа</h3>

            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <input class="modal_input" type="text" name="customer_name" maxlength="255" placeholder="Имя получателя *" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                <input class="modal_input" type="tel" name="customer_phone" maxlength="30" data-format="delivery-phone" placeholder="Телефон *" value="{{ Auth::check() ? Auth::user()->phone : '' }}" required>
                <input class="modal_input" type="email" name="customer_email" maxlength="255" placeholder="Email для получения *" value="{{ Auth::check() ? Auth::user()->email : '' }}" required>

                <div class="modal_radio_group">
                    <label class="modal_radio_label">
                        <input type="radio" name="certificate_type" value="electronic" checked onchange="document.getElementById('delivery_address_box').hidden = true;">
                        <span>Электронный сертификат (на Email)</span>
                    </label>
                    <label class="modal_radio_label">
                        <input type="radio" name="certificate_type" value="gift_box" onchange="document.getElementById('delivery_address_box').hidden = false;">
                        <span>В подарочной коробке (курьером)</span>
                    </label>
                </div>

                <div id="delivery_address_box" hidden>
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

                <button type="submit" class="basket_summary_button basket_checkout_submit">
                    Подтвердить и оплатить ({{ number_format($finalTotal, 0, '', ' ') }} ₽)
                </button>
            </form>
        </div>
    </div>
@endsection
