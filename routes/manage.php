<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:manage-store'])->prefix('admin')->group(function () {
    Route::post('/hooks', function (Request $request) {
        foreach (array_filter($request->validate(['stripe_webhook_secret' => 'nullable|string|max:500', 'dodo_webhook_secret' => 'nullable|string|max:500'])) as $name => $value) {
            DB::table('settings')->updateOrInsert(['name' => $name], ['value' => Crypt::encryptString($value)]);
        }

        return back();
    });
    Route::get('/', fn () => view('shop.admin', ['plans' => DB::table('plans')->get()]));
    Route::post('/plans/{id?}', function (Request $request, ?int $id = null) {
        $rules = ['name' => 'required|string|max:120', 'description' => 'required|string|max:2000', 'period' => 'required|in:monthly,annual,one-time'];
        foreach (['USD', 'INR', 'EUR'] as $currency) {
            $rules[$currency] = 'required|integer|min:1|max:999999999';
        }
        $data = $request->validate($rules);
        if ($id) {
            DB::table('plans')->where('id', $id)->update($data);
        } else {
            DB::table('plans')->insert($data);
        }

        return back();
    });
    Route::delete('/plans/{id}', function (int $id) {
        DB::table('plans')->where('id', $id)->delete();

        return back();
    });
    Route::post('/settings', function (Request $request) {
        $rules = ['support' => 'nullable|email', 'stripe_test_key' => 'nullable|string|starts_with:sk_test_', 'dodo_test_key' => 'nullable|string|max:500'];
        foreach (array_keys(config('policies')) as $page) {
            $rules[$page] = 'nullable|string|max:20000';
        }
        foreach (array_filter($request->validate($rules)) as $name => $value) {
            DB::table('settings')->updateOrInsert(['name' => $name], ['value' => Crypt::encryptString($value)]);
        }

        return back();
    });
});
Route::get('/contact', fn () => view('shop.contact', ['body' => DB::table('settings')->where('name', 'support')->exists() ? Crypt::decryptString(DB::table('settings')->where('name', 'support')->value('value')) : 'support@thebridge.com']));
Route::get('/policies/{page}', function (string $page) {
    $policies = config('policies');
    abort_unless(isset($policies[$page]), 404);
    [$title, $sections] = $policies[$page];
    $body = DB::table('settings')->where('name', $page)->value('value');
    return view('shop.page', ['title' => $title, 'sections' => $sections, 'body' => $body ? Crypt::decryptString($body) : null]);
});
