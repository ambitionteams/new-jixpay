<?php

namespace App\Providers;

use App\Support\Notify;
use App\Support\Settings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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

        // Speed: compile simple <x-icon name="x" [class="y"] /> and <x-icon :name="$expr" /> tags into a direct
        // Icons::svg() call instead of a full Blade component per icon (home/pricing render 200+ icons).
        // Same HTML output; any other form (name="{{ }}", extra attributes) still uses the component.
        // (prepareStringsForCompilationUsing runs before Blade compiles component tags; a precompiler would run too late.)
        Blade::prepareStringsForCompilationUsing(fn (string $view) => preg_replace_callback(
            '/<x-icon\s+(:?)name="([^"{}]+)"(?:\s+class="([^"{}]*)")?\s*\/>/',
            function (array $m) {
                $name = $m[1] === ':' ? '('.$m[2].')' : var_export($m[2], true);

                return '{!! \\App\\Support\\Icons::svg('.$name.', '.var_export($m[3] ?? '', true).') !!}';
            },
            $view
        ));
    }
}
