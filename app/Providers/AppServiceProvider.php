<?php

namespace App\Providers;

use App\Support\Notify;
use App\Support\Settings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        // Behind cPanel / proxies, make every generated link (gateway return URLs, emails) use https in production.
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
        $this->app->make(Settings::class)->applyMailConfig();
        ResetPassword::toMailUsing(fn ($user, string $token) => Notify::passwordReset($user, $token));
    }
}
