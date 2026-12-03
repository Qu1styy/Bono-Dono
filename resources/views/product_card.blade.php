@extends('layouts.app')

@section('title', $product->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/product_card.css') }}">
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
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="product_action_form">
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
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="product_action_form">
                    @csrf
                    <button type="submit" class="product_add_button">
                        Купить
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="reviews_block">
        <div class="reviews_header">
            <p class="reviews_title">Отзывы ({{ $product->reviews->count() }})</p>
            <button type="button" class="btn_add_review" onclick="document.getElementById('review_modal').classList.add('modal_overlay_open');">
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
            <p class="reviews_empty">Пока нет отзывов. Станьте первым!</p>
        @endforelse
    </section>

    <div class="modal_overlay" id="review_modal">
        <div class="modal_box">
            <button class="modal_close" onclick="document.getElementById('review_modal').classList.remove('modal_overlay_open');">✕</button>
            <h3 class="modal_heading">Оставить отзыв</h3>
            <form action="{{ route('review.store', $product->id) }}" method="POST">
                @csrf
                <input class="modal_input" type="text" name="author_name" maxlength="255" placeholder="Ваше имя *" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
                <select class="modal_select" name="rating" required>
                    <option value="5" selected>Оценка: 5 из 5 ★</option>
                    <option value="4">Оценка: 4 из 5 ★</option>
                    <option value="3">Оценка: 3 из 5 ★</option>
                    <option value="2">Оценка: 2 из 5 ★</option>
                    <option value="1">Оценка: 1 из 5 ★</option>
                </select>
                <textarea class="modal_textarea" name="text" minlength="3" maxlength="2000" placeholder="Ваш отзыв о впечатлении..." required></textarea>
                <button type="submit" class="btn_add_review review_submit">Отправить</button>
            </form>
        </div>
    </div>
@endsection
