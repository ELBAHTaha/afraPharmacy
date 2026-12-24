<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\HealthTip;
use App\Models\Preparation;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_published_products_in_both_languages(): void
    {
        $published = Product::factory()->create();
        $draft = Product::factory()->unpublished()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('products.show', ['locale' => 'fr', 'product' => $published]), false)
            ->assertSee(route('products.show', ['locale' => 'ar', 'product' => $published]), false)
            ->assertDontSee($draft->slug);
    }

    public function test_robots_blocks_all_crawlers_outside_production(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee("Disallow: /\n", false);
    }

    public function test_robots_allows_the_site_but_blocks_the_admin_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'))
            ->assertDontSee("Disallow: /\n", false);
    }

    public function test_sitemap_lists_the_tips_page_and_published_tips(): void
    {
        $published = HealthTip::factory()->create();
        $hidden = HealthTip::factory()->unpublished()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('tips.index', ['locale' => 'ar']), false)
            ->assertSee(route('tips.show', ['locale' => 'fr', 'healthTip' => $published]), false)
            ->assertSee(route('tips.show', ['locale' => 'ar', 'healthTip' => $published]), false)
            ->assertDontSee($hidden->slug);
    }

    public function test_sitemap_lists_published_preparations(): void
    {
        $published = Preparation::factory()->create();
        $hidden = Preparation::factory()->unpublished()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('preparations.show', ['locale' => 'fr', 'preparation' => $published]), false)
            ->assertSee(route('preparations.show', ['locale' => 'ar', 'preparation' => $published]), false)
            ->assertDontSee($hidden->slug);
    }
}
