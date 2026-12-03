@extends('layouts.app')

@section('title', 'Каталог — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/catalog.css') }}">
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Каталог впечатлений</div>
    </section>

    <section class="catalog_filter">
        <div class="catalog_filter_links">
            <a class="catalog_filter_link {{ !request('category') ? 'catalog_filter_link_active' : '' }}" href="{{ route('catalog', request()->only('search')) }}">Все</a>
            @foreach($categories as $cat)
                <a class="catalog_filter_link {{ request('category') === $cat->slug ? 'catalog_filter_link_active' : '' }}" href="{{ route('catalog', array_merge(request()->only('search'), ['category' => $cat->slug])) }}">{{ $cat->name }}</a>
            @endforeach
        </div>
        <form class="catalog_search" action="{{ route('catalog') }}" method="GET">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <label for="catalog_search"></label>
            <input class="catalog_search_input" id="catalog_search" name="search" maxlength="100" type="text" placeholder="Поиск подарка" value="{{ request('search') }}">
            <button class="button" type="submit">
                <img src="{{ asset('src/img/search.svg') }}" alt="поиск">
            </button>
        </form>
    </section>

    <section class="catalog_grid">
        @forelse($products as $product)
            <div class="catalog_card">
                <a href="{{ route('product', $product->slug) }}">
                    <img class="catalog_card_img" src="{{ asset($product->image) }}" alt="{{ $product->title }}">
                </a>
                <div>
                    <a href="{{ route('product', $product->slug) }}">
                        <p class="catalog_card_title">{{ $product->title }}</p>
                    </a>
                    <p class="catalog_card_subtitle">{{ $product->subtitle }}</p>
                </div>
                <div class="catalog_card_bottom">
                    <p class="catalog_card_price">{{ number_format($product->price, 0, '', ' ') }} ₽</p>
                    <a class="catalog_card_button" href="{{ route('product', $product->slug) }}">Подробнее</a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #8B8B8B;">
                Ничего не найдено по вашему запросу.
            </div>
        @endforelse
    </section>
@endsection
