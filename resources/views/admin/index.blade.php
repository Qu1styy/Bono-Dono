@extends('layouts.app')

@section('title', 'Панель администратора — Bono Dono')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/css/admin.css') }}">
@endpush

@section('content')
    <section class="card_name">
        <a class="card_name_button" href="{{ route('home') }}">
            <img src="{{ asset('src/img/button_left_big.svg') }}" alt="назад">
        </a>
        <div class="card_name_name">Панель администратора</div>
    </section>

    <div class="admin_section">
        <h2 class="admin_title">Заказы клиентов ({{ $orders->count() }})</h2>
        <div class="admin_table_scroll">
            <table class="admin_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Клиент</th>
                        <th>Контакты</th>
                        <th>Город</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        <tr>
                            <td><strong>{{ $o->id }}</strong></td>
                            <td>{{ $o->customer_name }}</td>
                            <td>{{ $o->customer_phone }}<br><small class="admin_muted_cell">{{ $o->customer_email }}</small></td>
                            <td>{{ $o->city }}</td>
                            <td><strong>{{ number_format($o->total_price, 0, '', ' ') }} ₽</strong></td>
                            <td>
                                <form action="{{ route('admin.orders.status', $o->id) }}" method="POST" class="admin_order_form">
                                    @csrf
                                    <select name="status" class="admin_select admin_status_select">
                                        <option value="new" {{ $o->status === 'new' ? 'selected' : '' }}>Новый</option>
                                        <option value="processing" {{ $o->status === 'processing' ? 'selected' : '' }}>В обработке</option>
                                        <option value="completed" {{ $o->status === 'completed' ? 'selected' : '' }}>Выполнен</option>
                                        <option value="cancelled" {{ $o->status === 'cancelled' ? 'selected' : '' }}>Отменён</option>
                                    </select>
                                    <button type="submit" class="admin_btn admin_status_submit">OK</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin_section">
        <h2 class="admin_title">Впечатления каталога ({{ $products->count() }})</h2>
        <div class="admin_table_scroll">
            <table class="admin_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td><img src="{{ asset($p->image) }}" alt="" class="admin_product_thumbnail"></td>
                            <td><strong>{{ $p->title }}</strong></td>
                            <td>{{ $p->category->name ?? 'Общая' }}</td>
                            <td>{{ number_format($p->price, 0, '', ' ') }} ₽</td>
                            <td>
                                <form action="{{ route('admin.products.delete', $p->id) }}" method="POST" onsubmit="return confirm('Удалить?');">
                                    @csrf
                                    <button type="submit" class="admin_btn_del">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin_create_block">
            <h3 class="admin_create_heading">Добавить впечатление</h3>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="admin_product_fields">
                    <input class="admin_input" type="text" name="title" minlength="2" maxlength="255" placeholder="Название впечатления *" required>
                    <select class="admin_select" name="category_id" required>
                        <option value="">Категория *</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <input class="admin_input" type="number" step="0.01" name="price" min="0" placeholder="Цена (руб.) *" required>
                    <input class="admin_input" type="text" name="subtitle" maxlength="255" placeholder="Подзаголовок (напр. 2 человека • 60 мин)">
                    <input class="admin_file" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                </div>
                <textarea class="admin_textarea" name="description" minlength="10" maxlength="5000" placeholder="Описание впечатления *" required></textarea>
                <button type="submit" class="admin_btn">Добавить в каталог</button>
            </form>
        </div>
    </div>

    <div class="admin_section">
        <h2 class="admin_title">Новости ({{ $news->count() }})</h2>
        <div class="admin_news_table">
            <table class="admin_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($news as $n)
                        <tr>
                            <td>{{ $n->id }}</td>
                            <td><strong>{{ $n->title }}</strong></td>
                            <td>
                                <form action="{{ route('admin.news.delete', $n->id) }}" method="POST" onsubmit="return confirm('Удалить новость?');">
                                    @csrf
                                    <button type="submit" class="admin_btn_del">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="admin_create_block">
            <h3 class="admin_create_heading">Добавить новость</h3>
            <form action="{{ route('admin.news.store') }}" method="POST">
                @csrf
                <input class="admin_input" type="text" name="title" minlength="2" maxlength="255" placeholder="Заголовок новости *" required>
                <textarea class="admin_textarea" name="content" minlength="10" maxlength="10000" placeholder="Текст новости *" required></textarea>
                <button type="submit" class="admin_btn">Опубликовать</button>
            </form>
        </div>
    </div>
@endsection
