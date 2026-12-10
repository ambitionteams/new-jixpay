<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_plans_and_issue_customer_invoice(): void
    {
        $admin = User::factory()->create(['admin' => true]);
        $customer = User::factory()->create();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $plan = ['name' => 'Review', 'description' => 'Site review', 'period' => 'monthly', 'INR' => 8000, 'USD' => 100, 'EUR' => 90];
        $this->post('/admin/plans', $plan)->assertRedirect();
        $id = DB::table('plans')->value('id');
        $this->post('/admin/plans/'.$id, array_merge($plan, ['USD' => 200]))->assertRedirect();
        $this->actingAs($customer)->post('/cart', ['plan' => $id, 'action' => 'add']);
        $this->post('/checkout', ['name' => 'Buyer', 'address' => 'Test', 'country' => 'US', 'type' => 'personal'])->assertRedirect();
        $order = DB::table('orders')->value('id');
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->post('/admin/invoices', ['order_id' => $order, 'number' => 'TEST-1', 'seller' => 'Test Seller', 'address' => 'Test address', 'seller_gstin' => '', 'sac' => '123456', 'place' => 'Test', 'cgst' => 0, 'sgst' => 0, 'igst' => 0, 'basis' => 'Test'])->assertRedirect();
        $this->delete('/admin/plans/'.$id)->assertRedirect();
        $this->actingAs($customer)->get('/invoices/'.$order)->assertOk()->assertSee('TEST-1')->assertSee('2.00');
        $this->actingAs($admin)->get('/invoices/'.$order)->assertNotFound();
    }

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
        $orderUrl = '/orders/'.DB::table('orders')->value('id');
        $this->get($orderUrl)->assertOk();
        $this->actingAs(User::factory()->create())->get($orderUrl)->assertNotFound();
        $this->get('/admin')->assertForbidden();
    }
}
