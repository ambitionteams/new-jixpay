<?php

use App\Http\Controllers\TestHooks;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

require __DIR__.'/shop.php';
require __DIR__.'/manage.php';
require __DIR__.'/payments.php';
require __DIR__.'/wallet.php';
require __DIR__.'/invoices.php';
Route::post('/hooks/test/{provider}', TestHooks::class)->withoutMiddleware(ValidateCsrfToken::class);
Route::get('/sitemap.xml', fn () => response()->view('shop.sitemap')->header('Content-Type', 'application/xml'));
