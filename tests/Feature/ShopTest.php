<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_checkout_uses_selected_price_and_requires_indian_business_gstin(): void
    {
        $id = DB::table('plans')->insertGetId(['name' => 'Site review', 'description' => 'Technical review', 'period' => 'one-time', 'USD' => 100, 'INR' => 8000, 'EUR' => 90]);
        $this->post('/register', ['name' => 'Customer', 'email' => 'buyer@example.test', 'password' => 'sample-test-password', 'password_confirmation' => 'sample-test-password'])->assertRedirect('/account');
        $this->post('/currency', ['currency' => 'INR']);
        $this->post('/cart', ['plan' => $id, 'action' => 'add']);
        $this->get('/cart')->assertOk()->assertSee('80.00');
        $billing = ['name' => 'Buyer', 'address' => 'Test address', 'type' => 'business', 'country' => 'IN'];
        $this->post('/checkout', $billing)->assertSessionHasErrors('gstin');
        $this->post('/checkout', $billing + ['gstin' => '27ABCDE1234F1Z5', 'total' => 1])->assertRedirect();
        $this->assertDatabaseHas('orders', ['total' => 8000, 'currency' => 'INR', 'status' => 'pending']);
        $this->get('/orders/1')->assertOk();
        $this->actingAs(User::factory()->create())->get('/orders/1')->assertNotFound();
        $this->get('/admin')->assertForbidden();
    }
}
