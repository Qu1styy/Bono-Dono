@extends('layouts.app')

@section('title', 'Выбор города — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/city.css') }}">
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Выберите город</div>
    </section>

    <section class="city">
        @php
            $cities = [
                ['name' => 'Томск', 'info' => 'Изумрудный город • Круглосуточно'],
                ['name' => 'Новосибирск', 'info' => 'ТРЦ Аура • 10:00 – 22:00'],
                ['name' => 'Кемерово', 'info' => 'ТРЦ Лапландия • 10:00 – 22:00'],
                ['name' => 'Красноярск', 'info' => 'ТРЦ Планета • 10:00 – 22:00'],
                ['name' => 'Москва', 'info' => 'Доставка курьером и электронные сертификаты'],
                ['name' => 'Санкт-Петербург', 'info' => 'Доставка курьером и электронные сертификаты'],
            ];
        @endphp

        @foreach($cities as $idx => $c)
            <a class="city_card {{ $currentCity === $c['name'] ? 'city_card_active' : '' }}" href="{{ route('city', ['city' => $c['name']]) }}" onclick="event.preventDefault(); document.getElementById('city_form_{{ $idx }}').submit();">
                <p class="city_card_name">{{ $c['name'] }}</p>
                <p class="city_card_info">{{ $c['info'] }}</p>
            </a>
            <form id="city_form_{{ $idx }}" action="{{ route('city') }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="city" value="{{ $c['name'] }}">
            </form>
        @endforeach
    </section>
@endsection
