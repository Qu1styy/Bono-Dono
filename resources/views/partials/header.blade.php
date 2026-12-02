<header class="header">
    <a class="header_button_location" href="{{ route('city') }}">
        {{ session('selected_city', 'Томск') }}
        <img src="{{ asset('src/img/icon.svg') }}" alt="локация">
    </a>
    <a class="header_logo" href="{{ route('home') }}"><img src="{{ asset('src/img/logo.svg') }}" alt="Bono-Dono"></a>
    <nav class="header_buttons_menu">
        @auth
            @if(Auth::user()->is_admin)
                <a class="header_admin_button" href="{{ route('admin.index') }}">Админка</a>
            @endif
        @endauth
        <a class="header_buttons_menu_button button" href="tel:+78002503362">
            <img src="{{ asset('src/img/telephone.svg') }}" alt="телефон">
        </a>
        <a class="header_buttons_menu_button button" href="{{ route('basket') }}" style="position: relative;">
            <img src="{{ asset('src/img/basket.svg') }}" alt="корзина">
            @php
                $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
            @endphp
            @if($cartCount > 0)
                <span style="position: absolute; top: -4px; right: -4px; background: #FEBA00; color: #fff; font-size: 11px; font-weight: bold; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #fff;">{{ $cartCount }}</span>
            @endif
        </a>
        <a class="header_buttons_menu_button button" href="{{ Auth::check() ? route('profil') : route('login') }}">
            <img src="{{ asset('src/img/profil.svg') }}" alt="профиль">
        </a>
        <a class="header_buttons_menu_button header_menu_toggle button" href="{{ route('menu') }}">
            <img src="{{ asset('src/img/menu.svg') }}" alt="меню">
        </a>
    </nav>
</header>
