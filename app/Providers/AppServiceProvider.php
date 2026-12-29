<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
        Paginator::defaultView('components.pagination');
        RateLimiter::for('login', fn (Request $r) => [
            Limit::perMinute(30)->by($r->ip()),
            Limit::perMinute(5)->by(mb_strtolower((string) $r->input('username')).'|'.$r->ip()),
        ]);
        RateLimiter::for('solve', fn (Request $r) => Limit::perMinute(20)->by($r->user()->id.'|'.(is_object($r->route('challenge')) ? $r->route('challenge')->getKey() : $r->route('challenge'))));
    }
}
