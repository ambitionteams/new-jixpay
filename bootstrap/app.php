<?php

use App\Http\Middleware\EnsureActive;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->append(SecurityHeaders::class);
        $middleware->appendToGroup('web', EnsureActive::class);
        $middleware->validateCsrfTokens(except: ['webhooks/*']);
        $middleware->redirectGuestsTo(fn ($request) => $request->is(admin_path(), admin_path().'/*') ? admin_url('login') : '/login');
        $middleware->redirectUsersTo(fn ($request) => $request->user()?->is_admin ? admin_url() : '/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['password', 'password_confirmation', 'current_password', 'stripe_secret_key', 'stripe_webhook_secret', 'cashfree_secret_key', 'razorpay_key_secret', 'razorpay_webhook_secret', 'mail_password']);
    })->create();
