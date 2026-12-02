@extends('layouts.app')

@section('title', 'Заказ оформлен — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/basket.css') }}">
    <style>
        .order_success_box {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            border: 1px solid #d9d9d9;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-sizing: border-box;
        }
        .order_success_title {
            font-size: 26px;
            margin-bottom: 15px;
            color: #222;
        }
        .order_details_list {
            margin: 30px 0;
            border: 1px solid #E5E5E5;
            border-radius: 12px;
            padding: 20px;
            text-align: left;
        }
        .order_details_row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 15px;
        }
        .order_details_row:last-child {
            border-bottom: none;
        }
    </style>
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
        <p style="color: #8B8B8B; font-size: 15px;">Мы отправили подтверждение на <strong>{{ $order->customer_email }}</strong>.</p>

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
                <div class="order_details_row" style="color: #27ae60;">
                    <span>Скидка по промокоду ({{ $order->promo_code }}):</span>
                    <span>-{{ number_format($order->discount_amount, 0, '', ' ') }} ₽</span>
                </div>
            @endif
            <div class="order_details_row" style="border-top: 1px solid #d9d9d9; margin-top: 10px; font-weight: bold; font-size: 18px;">
                <span>Итого к оплате:</span>
                <span style="color: #FEBA00;">{{ number_format($order->total_price, 0, '', ' ') }} ₽</span>
            </div>
        </div>

        <a class="basket_summary_button" href="{{ route('home') }}" style="display: inline-flex; width: auto; padding: 0 40px; margin: 0 auto;">
            На главную
        </a>
    </section>
@endsection
