<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('web', fn (Request $request) => [
            Limit::perMinute(120)->by('ip:' . $request->ip())->response($this->tooManyRequests(...)),
            Limit::perMinute(1200)->by('site')->response($this->tooManyRequests(...)),
        ]);

        RateLimiter::for('authentication', function (Request $request) {
            $attempts = 10;
            if ($request->routeIs('register.post')) {
                $attempts = 5;
            }

            $key = $request->route()->getName() . '|' . $request->ip();

            return Limit::perMinute($attempts)->by($key)->response($this->tooManyRequests(...));
        });
    }

    private function tooManyRequests(Request $request, array $headers): Response
    {
        $message = 'Слишком много запросов. Повторите попытку через ' . $headers['Retry-After'] . ' сек.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 429, $headers);
        }

        return response()->view('errors.429', ['message' => $message], 429, $headers);
    }
}
