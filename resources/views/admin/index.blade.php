@extends('layouts.app')

@section('title', 'Панель администратора — Bono Dono')

@push('styles')
    <style>
        .admin_section {
            border: 1px solid #d9d9d9;
            border-radius: 15px;
            width: 90%;
            margin: 30px auto;
            padding: 25px;
            box-sizing: border-box;
            background: #fff;
        }
        .admin_title {
            font-size: 22px;
            margin-bottom: 20px;
            color: #222;
        }
        .admin_table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .admin_table th, .admin_table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .admin_table th {
            background: #fafafa;
            color: #888;
        }
        .admin_news_table {
            max-height: 420px;
            overflow: auto;
            border: 1px solid #eee;
            border-radius: 10px;
        }
        .admin_news_table .admin_table th {
            position: sticky;
            top: 0;
            z-index: 1;
        }
        .admin_input, .admin_select, .admin_textarea {
            width: 100%;
            height: 42px;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            box-sizing: border-box;
            margin-bottom: 12px;
            outline: none;
        }
        .admin_file {
            width: 100%;
            height: 42px;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 13px;
            font-family: inherit;
            box-sizing: border-box;
            margin-bottom: 12px;
            background: #fff;
        }
        .admin_textarea {
            height: 80px;
            padding: 10px 14px;
            resize: vertical;
        }
        .admin_btn {
            height: 42px;
            padding: 0 24px;
            background: #FEBA00;
            color: white;
            border: 1px solid #d9d9d9;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            transition: 0.3s;
        }
        .admin_btn:hover {
            background: white;
            color: #FEBA00;
        }
        .admin_btn_del {
            padding: 6px 12px;
            background: #ffffff;
            color: #e74c3c;
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-family: inherit;
            transition: 0.2s;
        }
        .admin_btn_del:hover {
            background: #e74c3c;
            color: white;
            border-color: #e74c3c;
        }
    </style>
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
        <div style="overflow-x: auto;">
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
                            <td>{{ $o->customer_phone }}<br><small style="color: #888;">{{ $o->customer_email }}</small></td>
                            <td>{{ $o->city }}</td>
                            <td><strong>{{ number_format($o->total_price, 0, '', ' ') }} ₽</strong></td>
                            <td>
                                <form action="{{ route('admin.orders.status', $o->id) }}" method="POST" style="display: flex; gap: 6px;">
                                    @csrf
                                    <select name="status" class="admin_select" style="height: 32px; margin: 0; width: 130px; font-size: 12px;">
                                        <option value="new" {{ $o->status === 'new' ? 'selected' : '' }}>Новый</option>
                                        <option value="processing" {{ $o->status === 'processing' ? 'selected' : '' }}>В обработке</option>
                                        <option value="completed" {{ $o->status === 'completed' ? 'selected' : '' }}>Выполнен</option>
                                        <option value="cancelled" {{ $o->status === 'cancelled' ? 'selected' : '' }}>Отменён</option>
                                    </select>
                                    <button type="submit" class="admin_btn" style="height: 32px; padding: 0 10px; font-size: 12px;">OK</button>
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
        <div style="overflow-x: auto;">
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
                            <td><img src="{{ asset($p->image) }}" alt="" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;"></td>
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

        <div style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 20px;">
            <h3 style="font-size: 18px; margin-bottom: 15px;">Добавить впечатление</h3>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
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

        <div style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 20px;">
            <h3 style="font-size: 18px; margin-bottom: 15px;">Добавить новость</h3>
            <form action="{{ route('admin.news.store') }}" method="POST">
                @csrf
                <input class="admin_input" type="text" name="title" minlength="2" maxlength="255" placeholder="Заголовок новости *" required>
                <textarea class="admin_textarea" name="content" minlength="10" maxlength="10000" placeholder="Текст новости *" required></textarea>
                <button type="submit" class="admin_btn">Опубликовать</button>
            </form>
        </div>
    </div>
@endsection
