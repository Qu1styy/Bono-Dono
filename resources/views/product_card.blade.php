@extends('layouts.app')

@section('title', $product->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/product_card.css') }}">
    <style>
        .description_price_header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .btn-wishlist {
            background: none;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            width: 38px;
            height: 38px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d9d9d9;
            transition: 0.2s;
        }
        .btn-wishlist.active, .btn-wishlist:hover {
            color: #FEBA00;
            border-color: #FEBA00;
        }
        .reviews_block {
            width: 90%;
            margin: 40px auto;
            border: 1px solid #d9d9d9;
            border-radius: 15px;
            padding: 30px;
            box-sizing: border-box;
        }
        .reviews_header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .reviews_title {
            font-size: 24px;
        }
        .btn_add_review {
            padding: 10px 20px;
            background: #FEBA00;
            color: white;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn_add_review:hover {
            background: white;
            color: #FEBA00;
        }
        .review_item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .review_item:last-child {
            border-bottom: none;
        }
        .review_author_row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 15px;
        }
        .review_stars {
            color: #FEBA00;
        }
        .review_text {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
        /* Modal styling matching Bono Dono style */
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
            max-width: 500px;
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
        .modal_input, .modal_select, .modal_textarea {
            width: 100%;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            padding: 10px 15px;
            font-size: 14px;
            font-family: inherit;
            margin-bottom: 15px;
            box-sizing: border-box;
            outline: none;
        }
        .modal_textarea {
            min-height: 90px;
            resize: vertical;
        }
    </style>
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('catalog') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">{{ $product->title }}</div>
    </section>

    <section class="description">
        <div class="description_description">
            <div class="product_image_frame">
                <img class="product_image" src="{{ asset($product->image ?: 'src/img/horse.png') }}" alt="{{ $product->title }}">
            </div>
            <p class="description_description_name">Описание</p>
            <p class="description_description_text">{{ $product->description }}</p>
        </div>
        <div class="description_price">
            <div>
                <div class="description_price_header">
                    <div>
                        <p class="description_price_name">{{ $product->title }}</p>
                        <p class="description_price_subtitle">{{ $product->subtitle }}</p>
                    </div>
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-wishlist {{ $isWished ? 'active' : '' }}" title="В избранное">
                            ♥
                        </button>
                    </form>
                </div>
                <p class="description_price_price">{{ number_format($product->price, 0, '', ' ') }} ₽</p>
            </div>
            <div class="description_price_button">
                <div class="description_price_button_info">
                    <p>{{ $product->people_count }}</p>
                    <p>{{ $product->duration }}</p>
                </div>
                <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="width: 100%; height: 40px; background-color: #FEBA00; color: #FFFFFF; border-radius: 15px; border: 1px solid #d9d9d9; display: flex; justify-content: center; align-items: center; cursor: pointer; font-family: inherit; font-size: 16px; transition: 0.3s;">
                        Купить
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Блок отзывов в стиле Bono Dono -->
    <section class="reviews_block">
        <div class="reviews_header">
            <p class="reviews_title">Отзывы ({{ $product->reviews->count() }})</p>
            <button type="button" class="btn_add_review" onclick="document.getElementById('review_modal').style.display = 'flex';">
                Написать отзыв
            </button>
        </div>

        @forelse($product->reviews as $r)
            <div class="review_item">
                <div class="review_author_row">
                    <strong>{{ $r->author_name }}</strong>
                    <span class="review_stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $r->rating ? '★' : '☆' }}
                        @endfor
                    </span>
                </div>
                <p class="review_text">{{ $r->text }}</p>
            </div>
        @empty
            <p style="color: #8B8B8B; font-size: 14px;">Пока нет отзывов. Станьте первым!</p>
        @endforelse
    </section>

    <!-- Модалка отзыва -->
    <div class="modal_overlay" id="review_modal">
        <div class="modal_box">
            <button class="modal_close" onclick="document.getElementById('review_modal').style.display = 'none';">✕</button>
            <h3 style="font-size: 20px; margin-bottom: 20px;">Оставить отзыв</h3>
            <form action="{{ route('review.store', $product->id) }}" method="POST">
                @csrf
                <input class="modal_input" type="text" name="author_name" placeholder="Ваше имя *" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                <select class="modal_select" name="rating" required>
                    <option value="5" selected>Оценка: 5 из 5 ★</option>
                    <option value="4">Оценка: 4 из 5 ★</option>
                    <option value="3">Оценка: 3 из 5 ★</option>
                    <option value="2">Оценка: 2 из 5 ★</option>
                    <option value="1">Оценка: 1 из 5 ★</option>
                </select>
                <textarea class="modal_textarea" name="text" placeholder="Ваш отзыв о впечатлении..." required></textarea>
                <button type="submit" class="btn_add_review" style="width: 100%; height: 44px;">Отправить</button>
            </form>
        </div>
    </div>
@endsection
