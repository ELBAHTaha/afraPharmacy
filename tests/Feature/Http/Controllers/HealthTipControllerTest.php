<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\HealthTip;
use App\Models\PharmacySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthTipControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_published_tips_in_each_language(): void
    {
        HealthTip::factory()->create(['title_fr' => 'Bien s’hydrater', 'title_ar' => 'شرب الماء']);
        HealthTip::factory()->unpublished()->create(['title_fr' => 'Brouillon caché', 'title_ar' => 'مسودة مخفية']);

        $this->get('/fr/conseils-sante')
            ->assertOk()
            ->assertSee('Bien s’hydrater')
            ->assertDontSee('Brouillon caché');

        $this->get('/ar/conseils-sante')
            ->assertOk()
            ->assertSee('شرب الماء')
            ->assertDontSee('مسودة مخفية');
    }

    public function test_index_says_so_when_nothing_is_published(): void
    {
        $this->get('/fr/conseils-sante')
            ->assertOk()
            ->assertSee('Aucun conseil n’est publié pour le moment.');
    }

    public function test_show_renders_the_body_as_escaped_paragraphs_and_lists(): void
    {
        $tip = HealthTip::factory()->create([
            'title_fr' => 'Fièvre de l’enfant',
            'body_fr' => "Gardez votre calme.\n\n- Faites-le boire\n- Découvrez-le <script>alert(1)</script>",
        ]);

        $this->get("/fr/conseils-sante/{$tip->slug}")
            ->assertOk()
            ->assertSee('Fièvre de l’enfant')
            ->assertSee('<li', false)
            ->assertSeeInOrder(['Gardez votre calme.', 'Faites-le boire', 'Découvrez-le'])
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('ne remplacent pas l’avis d’un médecin');
    }

    public function test_show_prefills_a_whatsapp_question_about_the_tip(): void
    {
        PharmacySetting::current()->update(['whatsapp_number' => '06 12 34 56 78']);
        $tip = HealthTip::factory()->create(['title_fr' => 'Protection solaire']);

        $this->get("/fr/conseils-sante/{$tip->slug}")
            ->assertOk()
            ->assertSee('https://wa.me/212612345678?text='.rawurlencode('Bonjour Pharmacie Afra, j’ai une question au sujet du conseil « Protection solaire ».'), false);
    }

    public function test_show_falls_back_to_french_when_arabic_is_empty(): void
    {
        $tip = HealthTip::factory()->create(['title_fr' => 'Bien dormir', 'title_ar' => '']);

        $this->get("/ar/conseils-sante/{$tip->slug}")
            ->assertOk()
            ->assertSee('Bien dormir');
    }

    public function test_hidden_tip_is_not_found_for_visitors_and_non_admins(): void
    {
        $tip = HealthTip::factory()->unpublished()->create();

        $this->get("/fr/conseils-sante/{$tip->slug}")->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get("/fr/conseils-sante/{$tip->slug}")
            ->assertNotFound();
    }

    public function test_admin_can_preview_a_hidden_tip_and_it_is_not_indexed(): void
    {
        $tip = HealthTip::factory()->unpublished()->create(['title_fr' => 'Conseil en préparation']);

        $this->actingAs(User::factory()->admin()->create())
            ->get("/fr/conseils-sante/{$tip->slug}")
            ->assertOk()
            ->assertSee('Conseil en préparation')
            ->assertSee('Aperçu administrateur')
            ->assertSee('noindex', false);
    }

    public function test_unknown_tip_is_not_found(): void
    {
        $this->get('/fr/conseils-sante/conseil-inexistant')->assertNotFound();
    }
}
