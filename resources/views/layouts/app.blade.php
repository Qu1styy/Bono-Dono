<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bono Dono')</title>
    <link rel="stylesheet" href="{{ asset('src/css/main.css') }}">
    @stack('styles')
</head>
<body @hasSection("body-class") class="@yield('body-class')" @endif>

@include('partials.header')

@php
    $toasts = [];
    $flashMessages = [
        'success' => 'success',
        'error' => 'error',
        'info' => 'info',
        'warning' => 'warning',
        'promo_success' => 'success',
        'promo_error' => 'error',
        'profile_success' => 'success',
        'password_success' => 'success',
        'password_error' => 'error',
        'bonus_success' => 'success',
        'bonus_error' => 'error',
        'review_success' => 'success',
    ];

    foreach ($flashMessages as $key => $type) {
        if (session()->has($key)) {
            $toasts[] = ['type' => $type, 'message' => session($key)];
        }
    }

    if ($errors->any()) {
        $toasts[] = ['type' => 'error', 'message' => $errors->first()];
    }
@endphp

@if(count($toasts))
    <div class="toast-container" aria-live="polite" aria-atomic="true">
        @foreach($toasts as $toast)
            <div class="toast toast--{{ $toast['type'] }}" role="alert">
                <span class="toast__icon">
                    {{ $toast['type'] === 'success' ? '✓' : ($toast['type'] === 'error' ? '!' : 'i') }}
                </span>
                <span class="toast__message">{{ $toast['message'] }}</span>
                @sectionMissing('without-scripts')
                    <button class="toast__close" type="button" aria-label="Закрыть">×</button>
                @endif
            </div>
        @endforeach
    </div>
@endif

<main>
    @yield('content')
</main>

@include('partials.footer')

@sectionMissing('without-scripts')
@stack('scripts')
<script src="{{ asset('src/js/validation.js') }}" defer></script>
<script>
    document.querySelectorAll('.toast').forEach((toast) => {
        const removeToast = () => {
            toast.classList.add('toast--hide');
            setTimeout(() => toast.remove(), 250);
        };

        toast.querySelector('.toast__close')?.addEventListener('click', removeToast);
        setTimeout(removeToast, 3000);
    });
</script>
@endif
</body>
</html>
