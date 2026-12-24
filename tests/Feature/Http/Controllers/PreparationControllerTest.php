<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\PharmacySetting;
use App\Models\Preparation;
use App\Models\User;
use Database\Seeders\PreparationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreparationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_seeded_preparation_has_its_own_page_in_both_languages(): void
    {
        $this->seed(PreparationSeeder::class);

        foreach (['mycose', 'eczema', 'visage', 'cheveux'] as $slug) {
            $preparation = Preparation::query()->where('slug', $slug)->sole();

            $this->get("/fr/preparations/{$slug}")->assertOk()->assertSee($preparation->title_fr);
            $this->get("/ar/preparations/{$slug}")->assertOk()->assertSee($preparation->title_ar);
        }
    }

    public function test_show_renders_the_body_as_escaped_paragraphs_and_lists(): void
    {
        $preparation = Preparation::factory()->create([
            'body_fr' => "Demandez conseil.\n\n- Séchez la peau\n- Hydratez <script>alert(1)</script>",
        ]);

        $this->get("/fr/preparations/{$preparation->slug}")
            ->assertOk()
            ->assertSeeInOrder(['Demandez conseil.', '<li', 'Séchez la peau', 'Hydratez'], false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_show_prefills_a_whatsapp_question_about_the_preparation(): void
    {
        PharmacySetting::row()->update(['whatsapp_number' => '0605093474']);
        $preparation = Preparation::factory()->create(['title_fr' => 'Préparation mycose']);

        $this->get("/fr/preparations/{$preparation->slug}")
            ->assertOk()
            ->assertSee('wa.me/212605093474?text='.rawurlencode('Bonjour Pharmacie Afra, je souhaite avoir des informations sur : Préparation mycose.'), false);
    }

    public function test_show_displays_the_photo_when_there_is_one(): void
    {
        $preparation = Preparation::factory()->create(['image' => 'preparations/pot.webp']);

        $this->get("/fr/preparations/{$preparation->slug}")
            ->assertOk()
            ->assertSee('<img src="'.$preparation->imageUrl().'"', false);
    }

    public function test_show_links_to_the_other_published_preparations(): void
    {
        $preparation = Preparation::factory()->create();
        $other = Preparation::factory()->create();
        $hidden = Preparation::factory()->unpublished()->create();

        $this->get("/fr/preparations/{$preparation->slug}")
            ->assertOk()
            ->assertSee(route('preparations.show', ['locale' => 'fr', 'preparation' => $other]), false)
            ->assertDontSee($hidden->title_fr);
    }

    public function test_hidden_preparation_is_not_found_for_visitors_and_non_admins(): void
    {
        $preparation = Preparation::factory()->unpublished()->create();

        $this->get("/fr/preparations/{$preparation->slug}")->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get("/fr/preparations/{$preparation->slug}")
            ->assertNotFound();
    }

    public function test_admin_can_preview_a_hidden_preparation(): void
    {
        $preparation = Preparation::factory()->unpublished()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->get("/fr/preparations/{$preparation->slug}")
            ->assertOk()
            ->assertSee('Aperçu administrateur')
            ->assertSee('noindex', false);
    }

    public function test_unknown_preparation_is_not_found(): void
    {
        $this->get('/fr/preparations/inconnue')->assertNotFound();
    }
}
