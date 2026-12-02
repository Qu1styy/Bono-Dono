@extends('layouts.app')

@section('title', 'Ресурс не найден')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/error.css') }}">
@endpush

@section('content')
    <section>
        <img src="{{ asset('src/img/Vector.svg') }}" alt="Картинка подарка">
        <div class="content">
            <div class="text">
                <h1>404</h1>
                <p>Ресурс не найден</p>
            </div>
            <a href="{{ route('home') }}">Вернуться на главную</a>
        </div>
    </section>
@endsection
