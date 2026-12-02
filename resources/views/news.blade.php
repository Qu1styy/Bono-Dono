@extends('layouts.app')

@section('title', 'Новости')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/news.css') }}">
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Новости</div>
    </section>

    <section class="news">
        @forelse($newsList as $item)
            <div class="news_card">
                <img src="{{ asset('src/img/news_img.png') }}" alt="{{ $item->title }}">
                <p class="news_card_title">{{ $item->title }}</p>
                <p class="news_card_date">{{ $item->content }}</p>
                <p class="news_card_date_date">{{ $item->published_at ? date('d.m.Y', strtotime($item->published_at)) : '27 декабря 2025' }}</p>
            </div>
        @empty
            <p style="text-align: center; color: #8B8B8B; width: 100%; grid-column: 1 / -1;">Новостей пока нет.</p>
        @endforelse
    </section>
@endsection
