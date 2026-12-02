@extends('layouts.app')

@section('title', 'Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/index.css') }}">
@endpush

@section('content')
    <section class="promo">
        <button class="promo_navigation_arrow" type="button" data-promo-direction="prev" aria-label="Предыдущая акция">
            <img src="{{ asset('src/img/button_left.svg') }}" alt="назад">
        </button>

        <div class="promo_slides">
            <article class="promo_slide promo_slide_active" style="--promo-background: url('{{ asset('src/img/promo2.svg') }}');">
                <div class="promo_content">
                    <div class="promo_text">
                        <p class="promo_text_var-1">Акция “НЕобычный подарок”</p>
                        <p class="promo_text_var-2">-15%</p>
                        <p class="promo_text_var-3">Скидка на готовые наборы c 8 по 21 сентября</p>
                        <a class="button" href="{{ route('catalog') }}">Выбрать набор</a>
                    </div>
                </div>
            </article>

            <article class="promo_slide promo_slide_gifts" style="--promo-background: url('{{ asset('src/img/promo-gifts.png') }}');">
                <div class="promo_content">
                    <div class="promo_text">
                        <p class="promo_text_var-1">Подарок для двоих</p>
                        <p class="promo_text_var-2">-20%</p>
                        <p class="promo_text_var-3">Выбирайте впечатления для особенного дня</p>
                        <a class="button" href="{{ route('catalog') }}">Выбрать подарок</a>
                    </div>
                </div>
            </article>
        </div>

        <button class="promo_navigation_arrow" type="button" data-promo-direction="next" aria-label="Следующая акция">
            <img src="{{ asset('src/img/button_right.svg') }}" alt="вперёд">
        </button>
    </section>

    <section class="quality">
        <div class="quality_block"><img src="{{ asset('src/img/hlopuska.svg') }}" alt="хлопушка">
            <p>Дарите праздник</p></div>
        <div class="quality_block"><img src="{{ asset('src/img/diamond.svg') }}" alt="алмаз">
            <p>Копи бонусы</p></div>
        <div class="quality_block"><img src="{{ asset('src/img/sale.svg') }}" alt="скидка">
            <p>Лучшие цены</p></div>
        <div class="quality_block"><img src="{{ asset('src/img/fura.svg') }}" alt="грузовик">
            <p>Доставка</p></div>
        <div class="quality_block"><img src="{{ asset('src/img/sms.svg') }}" alt="Смска">
            <p>7496 отзывов</p></div>
    </section>

    <section class="search">
        <a class="search_button_catalog" href="{{ route('catalog') }}"> Каталог
            <img src="{{ asset('src/img/catalog.svg') }}" alt="каталог">
        </a>

        <nav class="search_nav_center">
            @foreach($categories as $category)
                <a href="{{ route('catalog', ['category' => $category->slug]) }}">{{ $category->name }}</a>
            @endforeach
            <a href="{{ route('news') }}">Акции</a>
        </nav>

        <a class="search_button_search button" href="{{ route('catalog') }}">
            <img src="{{ asset('src/img/search.svg') }}" alt="поиск">
        </a>
    </section>

    <section class="product-list" id="product-list">
        @php
            $cardClasses = ['product-list_card_horse', 'product-list_card_butterfly', 'product-list_card_wish'];
        @endphp
        @foreach($promoProducts as $index => $prod)
            <div class="product-list_card {{ $cardClasses[$index % 3] }}">
                <a class="button" href="{{ route('product', $prod->slug) }}">
                    {{ $prod->title }}
                </a>
            </div>
        @endforeach
    </section>

    <section class="news">
        <div class="news_name">
            <h1>Новости</h1>
        </div>
        <div class="news_content">
            @php
                $newsClasses = ['news_content_may', 'news_content_nov', 'news_content_jan'];
            @endphp
            @foreach($news as $idx => $item)
                <div class="news_content_card {{ $newsClasses[$idx % 3] }}">
                    <p class="news_content_card_name">{{ $item->title }}</p>
                    <p class="news_content_card_info">{{ Str::limit($item->content, 65) }}</p>
                </div>
            @endforeach
        </div>
        <a class="button news_more_button" href="{{ route('news') }}">Больше новостей</a>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const slides = [...document.querySelectorAll('.promo_slide')];
            const arrows = document.querySelectorAll('[data-promo-direction]');
            let activeIndex = 0;

            const showSlide = (index) => {
                activeIndex = (index + slides.length) % slides.length;
                slides.forEach((slide, slideIndex) => {
                    slide.classList.toggle('promo_slide_active', slideIndex === activeIndex);
                });
            };

            arrows.forEach((arrow) => {
                arrow.addEventListener('click', () => {
                    showSlide(activeIndex + (arrow.dataset.promoDirection === 'next' ? 1 : -1));
                });
            });
        })();
    </script>
@endpush
