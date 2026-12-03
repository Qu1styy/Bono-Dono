@extends('layouts.app')

@section('title', 'Заказ оформлен — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/basket.css') }}">
    <link rel="stylesheet" href="{{ asset('src/css/order_success.css') }}">
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Заказ оформлен</div>
    </section>

    <section class="order_success_box">
        <h1 class="order_success_title">Спасибо за ваш заказ #{{ $order->id }}!</h1>
        <p class="order_confirmation_note">Мы отправили подтверждение на <strong>{{ $order->customer_email }}</strong>.</p>

        <div class="order_details_list">
            <div class="order_details_row">
                <span>Получатель:</span>
                <strong>{{ $order->customer_name }} ({{ $order->customer_phone }})</strong>
            </div>
            <div class="order_details_row">
                <span>Город:</span>
                <span>{{ $order->city }}</span>
            </div>
            <div class="order_details_row">
                <span>Формат получения:</span>
                <span>{{ $order->certificate_type === 'gift_box' ? 'Подарочная коробка' : 'Электронный сертификат' }}</span>
            </div>
            @if($order->delivery_address)
                <div class="order_details_row">
                    <span>Адрес доставки:</span>
                    <span>{{ $order->delivery_address }}</span>
                </div>
            @endif
            @foreach($order->items as $it)
                <div class="order_details_row">
                    <span>{{ $it->product->title ?? 'Впечатление' }} × {{ $it->quantity }}</span>
                    <span>{{ number_format($it->price * $it->quantity, 0, '', ' ') }} ₽</span>
                </div>
            @endforeach
            @if($order->promo_code)
                <div class="order_details_row order_discount_value">
                    <span>Скидка по промокоду ({{ $order->promo_code }}):</span>
                    <span>-{{ number_format($order->discount_amount, 0, '', ' ') }} ₽</span>
                </div>
            @endif
            <div class="order_details_row order_total_row">
                <span>Итого к оплате:</span>
                <span class="order_total_value">{{ number_format($order->total_price, 0, '', ' ') }} ₽</span>
            </div>
        </div>

        <a class="basket_summary_button order_home_button" href="{{ route('home') }}">
            На главную
        </a>
    </section>
@endsection
