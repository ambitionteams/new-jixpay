<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_work_without_price_records(): void
    {
        foreach ([
            '/' => 'Build for the web.',
            '/services' => 'Choose your',
            '/services/web' => 'A website built around the next click.',
            '/services/software' => 'Give your workflow a home.',
            '/services/seo' => 'Help search engines read the right pages.',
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
