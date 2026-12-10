<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentsTest extends TestCase
{
    use RefreshDatabase;

    private function order(): object
    {
        $customer = User::factory()->create();
        $this->actingAs($customer);
        $id = DB::table('orders')->insertGetId(['user_id' => $customer->id, 'checkout_key' => Str::uuid(), 'currency' => 'USD', 'total' => 1000, 'billing' => '{}', 'items' => '[]', 'created_at' => now(), 'updated_at' => now()]);

        return DB::table('orders')->find($id);
    }

    public function test_signed_stripe_test_event_is_idempotent_and_live_event_ignored(): void
    {
        $order = $this->order();
        $secret = Str::random(30);
        DB::table('settings')->insert(['name' => 'stripe_webhook_secret', 'value' => Crypt::encryptString($secret)]);
        $event = ['type' => 'checkout.session.completed', 'livemode' => true, 'data' => ['object' => ['payment_status' => 'paid', 'amount_total' => 1000, 'currency' => 'usd', 'metadata' => ['order_key' => $order->checkout_key]]]];
        $send = function ($event) use ($secret) {
            $body = json_encode($event);
            $time = time();

            return $this->call('POST', '/hooks/test/stripe', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => 't='.$time.',v1='.hash_hmac('sha256', $time.'.'.$body, $secret)], $body);
        };
        $this->postJson('/hooks/test/stripe', $event)->assertBadRequest();
        $send($event)->assertNoContent();
        $this->assertDatabaseHas('orders', ['status' => 'pending']);
        $event['livemode'] = false;
        $send($event)->assertNoContent();
        $send($event)->assertNoContent();
        $this->assertDatabaseHas('orders', ['status' => 'test-paid']);
    }

    public function test_test_checkout_requires_settings_and_contacts_only_sandbox(): void
    {
        $order = $this->order();
        Http::preventStrayRequests();
        $this->post('/orders/'.$order->id.'/pay/dodo')->assertStatus(503);
        DB::table('settings')->insert(['name' => 'dodo_test_key', 'value' => Crypt::encryptString(Str::random(24))]);
        config(['services.dodo.products.USD' => 'test-product']);
        Http::fake(['https://test.dodopayments.com/checkouts' => Http::response(['checkout_url' => 'https://example.test/sandbox'])]);
        $this->post('/orders/'.$order->id.'/pay/dodo')->assertRedirect('https://example.test/sandbox');
        $this->assertDatabaseHas('orders', ['status' => 'pending']);
    }

    public function test_service_credits_cannot_cross_currencies_or_be_spent_twice(): void
    {
        $order = $this->order();
        $grant = ['user_id' => $order->user_id, 'amount' => 1000, 'created_at' => now(), 'updated_at' => now()];
        DB::table('credits')->insert($grant + ['reference' => 'a', 'currency' => 'EUR']);
        $this->post('/orders/'.$order->id.'/credits')->assertUnprocessable();
        DB::table('credits')->insert($grant + ['reference' => 'b', 'currency' => 'USD']);
        $this->post('/orders/'.$order->id.'/credits')->assertRedirect();
        $this->post('/orders/'.$order->id.'/credits')->assertRedirect();
        $this->assertDatabaseCount('credits', 3);
        $this->assertDatabaseHas('orders', ['status' => 'credit-paid']);
    }
}
