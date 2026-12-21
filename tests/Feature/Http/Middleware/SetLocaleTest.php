<?php

namespace Tests\Feature\Http\Middleware;

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SetLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_french_by_default(): void
    {
        $this->get('/')->assertRedirect('/fr');
    }

    public function test_root_redirects_to_the_language_remembered_in_the_cookie(): void
    {
        $this->withCookie(SetLocale::COOKIE, 'ar')
            ->get('/')
            ->assertRedirect('/ar');
    }

    public function test_root_ignores_an_unsupported_cookie_language(): void
    {
        $this->withCookie(SetLocale::COOKIE, 'en')
            ->get('/')
            ->assertRedirect('/fr');
    }

    public function test_visiting_a_language_remembers_it_in_a_cookie(): void
    {
        $this->get('/ar')
            ->assertOk()
            ->assertCookie(SetLocale::COOKIE, 'ar');
    }

    public function test_french_pages_render_left_to_right(): void
    {
        $this->get('/fr')
            ->assertOk()
            ->assertSee('<html lang="fr" dir="ltr"', false);
    }

    public function test_arabic_pages_render_right_to_left(): void
    {
        $this->get('/ar')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false);
    }

    public function test_unsupported_language_prefix_returns_404(): void
    {
        $this->get('/en')->assertNotFound();
    }
}
