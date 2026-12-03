@extends('layouts.app')

@section('title', 'Новости')
@section('without-scripts', 'true')
@section('body-class', 'news_page')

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
                <p class="news_card_title">{{ $item->title }}</p>
                <p class="news_card_date">{{ $item->content }}</p>
                <p class="news_card_date_date">{{ $item->published_at ? date('d.m.Y', strtotime($item->published_at)) : '27 декабря 2025' }}</p>
            </div>
        @empty
            <p class="news_empty">Новостей пока нет.</p>
        @endforelse
    </section>
@endsection
