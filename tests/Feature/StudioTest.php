<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_installed_offers_can_be_ordered_and_install_preserves_admin_prices(): void
    {
        $this->artisan('jixpay:install-plans')->assertSuccessful();
        $this->assertDatabaseCount('plans', 4);
        $plan = \Illuminate\Support\Facades\DB::table('plans')->where('name', 'CRM Pipeline Setup')->first();
        $this->get('/services/crm')->assertOk()->assertSee('699.00')->assertSee('Add to cart');
        $this->post('/currency', ['currency' => 'EUR']);
        $this->post('/cart', ['plan' => $plan->id, 'action' => 'add'])->assertRedirect('/cart');
        $this->get('/cart')->assertSee('649.00');
        \Illuminate\Support\Facades\DB::table('plans')->where('id', $plan->id)->update(['USD' => 55500]);
        $this->artisan('jixpay:install-plans')->assertSuccessful();
        $this->assertDatabaseCount('plans', 4);
        $this->assertDatabaseHas('plans', ['id' => $plan->id, 'USD' => 55500]);
        $this->get('/media/studio-desk.jpg')->assertOk();
    }

    public function test_public_pages_work_without_price_records(): void
    {
        foreach ([
            '/' => 'Build your website.',
            '/services' => 'Choose your',
            '/services/web' => 'A website built around the next click.',
            '/services/software' => 'Give your workflow a home.',
            '/services/seo' => 'Make priority pages easier to discover.',
            '/services/crm' => 'Give every opportunity a next step.',
            '/policies/cookies' => 'Browser controls',
            '/policies/refunds' => 'Unpaid orders',
            '/pricing' => 'Request a scoped quote',
            '/process' => 'Take ownership',
            '/contact' => 'Order support',
        ] as $url => $copy) {
            $this->get($url)->assertOk()->assertSeeText($copy);
        }
        $this->get('/services/unknown')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/services/seo');
    }
}
