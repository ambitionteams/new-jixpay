<?php

use App\Http\Controllers\TestPayments;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'throttle:20,1'])->group(function () {
    Route::post('/orders/{id}/pay/{provider}', [TestPayments::class, 'start']);
    Route::get('/orders/{id}/verify/{provider}', [TestPayments::class, 'verify']);
});
