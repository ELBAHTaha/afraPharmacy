<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Faq;
use App\Models\HealthTip;
use App\Models\PharmacySetting;
use App\Models\Preparation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_shows_the_contact_details_as_links_in_each_language(): void
    {
        PharmacySetting::row()->update([
            'phone' => '05 36 35 08 08',
            'whatsapp_number' => '0605093474',
            'address_fr' => 'Rue Moulay Rachid, Nador',
            'address_ar' => 'شارع مولاي رشيد',
        ]);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('images/hero-boutique.webp', false)
            ->assertSeeInOrder(['id="hero-title"', 'La Famille – La Santé', 'tel:+212536350808', 'wa.me/212605093474', '06 05 09 34 74', 'Rue Moulay Rachid, Nador', 'id="categories-title"'], false);

        $this->get('/ar')
            ->assertOk()
            ->assertSeeInOrder(['id="hero-title"', 'صيدلية', 'أفرا', 'شارع مولاي رشيد', 'id="categories-title"'], false);
    }

    public function test_hero_leaves_out_contact_details_that_are_not_set(): void
    {
        PharmacySetting::row()->update(['phone' => null, 'whatsapp_number' => null, 'address_fr' => null, 'address_ar' => null]);

        $this->get('/fr')->assertOk()->assertDontSee('href="tel:', false)->assertDontSee('href=""', false);
    }

    public function test_hero_photo_set_in_the_admin_replaces_the_default_one(): void
    {
        PharmacySetting::row()->update(['hero_image' => 'branding/facade.webp']);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('branding/facade.webp', false)
            ->assertDontSee('images/hero-boutique.webp', false);
    }

    public function test_shows_the_published_preparations_in_order_with_a_link_to_their_page(): void
    {
        $second = Preparation::factory()->create(['title_fr' => 'Préparation eczéma', 'title_ar' => 'مستحضر الأكزيما', 'sort_order' => 20]);
        $first = Preparation::factory()->create(['title_fr' => 'Préparation mycose', 'title_ar' => 'مستحضر الفطريات', 'sort_order' => 10]);
        Preparation::factory()->unpublished()->create(['title_fr' => 'Préparation masquée']);

        $this->get('/fr')
            ->assertOk()
            ->assertSeeInOrder([
                'id="preparations"',
                route('preparations.show', ['locale' => 'fr', 'preparation' => $first]), 'Préparation mycose',
                route('preparations.show', ['locale' => 'fr', 'preparation' => $second]), 'Préparation eczéma',
            ], false)
            ->assertDontSee('Préparation masquée');

        $this->get('/ar')
            ->assertOk()
            ->assertSeeInOrder(['id="preparations"', 'مستحضر الفطريات', 'مستحضر الأكزيما'], false);
    }

    public function test_services_link_to_the_preparations_in_each_language(): void
    {
        Preparation::factory()->create();

        $this->get('/fr')->assertOk()->assertSeeInOrder(['id="services"', 'href="#preparations"', 'Voir nos préparations', 'id="preparations"'], false);
        $this->get('/ar')->assertOk()->assertSeeInOrder(['id="services"', 'href="#preparations"', 'اكتشفوا مستحضراتنا', 'id="preparations"'], false);
    }

    public function test_hides_the_preparations_section_when_none_is_published(): void
    {
        Preparation::factory()->unpublished()->create();

        $this->get('/fr')
            ->assertOk()
            ->assertDontSee('id="preparations"', false)
            ->assertDontSee('href="#preparations"', false);
    }

    public function test_shows_the_titular_pharmacist_in_each_language(): void
    {
        PharmacySetting::row()->update([
            'pharmacist_name_fr' => 'Nasrin Arigui',
            'pharmacist_name_ar' => 'نسرين',
        ]);

        $this->get('/fr')->assertOk()->assertSee('Dr Nasrin Arigui');
        $this->get('/ar')->assertOk()->assertSee('د. نسرين');
    }

    public function test_arabic_page_falls_back_to_the_french_pharmacist_name(): void
    {
        PharmacySetting::row()->update(['pharmacist_name_fr' => 'Nasrin Arigui']);

        $this->get('/ar')->assertOk()->assertSee('د. Nasrin Arigui');
    }

    public function test_hides_the_pharmacist_line_when_no_name_is_set(): void
    {
        $this->get('/fr')
            ->assertOk()
            ->assertDontSee('Titulaire de la pharmacie');
    }

    public function test_footer_credits_the_developer_in_each_language(): void
    {
        $this->get('/fr')->assertOk()->assertSeeInOrder(['Développé par', 'href="https://keyinov.com"'], false);
        $this->get('/ar')->assertOk()->assertSeeInOrder(['تطوير', 'href="https://keyinov.com"'], false);
    }

    public function test_map_is_pinned_on_the_coordinates_of_the_google_maps_link(): void
    {
        PharmacySetting::row()->update([
            'address_fr' => 'Rue Moulay Rachid, Jaadar, Afra, Zeghanghane - Nador',
            'google_maps_url' => "https://www.google.com/maps/place/35%C2%B009'07.3%22N+2%C2%B058'48.1%22W/@35.1520248,-2.9826149,17z/data=!3m1!4b1!4m4!3m3!8m2!3d35.1520248!4d-2.98004?hl=en",
        ]);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('https://maps.google.com/maps?q=35.1520248%2C-2.98004&amp;hl=fr&amp;z=17&amp;output=embed', false);
    }

    public function test_map_falls_back_to_the_address_when_the_link_has_no_coordinates(): void
    {
        PharmacySetting::row()->update([
            'address_fr' => 'Rue Moulay Rachid, Nador',
            'google_maps_url' => 'https://maps.app.goo.gl/AbCdEf123',
        ]);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('https://maps.google.com/maps?q=Pharmacie+Afra%2C+Rue+Moulay+Rachid%2C+Nador', false);
    }

    public function test_map_shows_from_the_coordinates_alone(): void
    {
        PharmacySetting::row()->update([
            'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=35.1520248,-2.98004',
        ]);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('q=35.1520248%2C-2.98004', false);
    }

    public function test_address_and_map_come_before_the_products_in_each_language(): void
    {
        PharmacySetting::row()->update([
            'address_fr' => 'Rue Moulay Rachid, Nador',
            'address_ar' => 'شارع مولاي رشيد',
        ]);

        foreach (['fr' => 'Rue Moulay Rachid, Nador', 'ar' => 'شارع مولاي رشيد'] as $locale => $address) {
            $response = $this->get("/{$locale}")
                ->assertOk()
                ->assertSeeInOrder(['id="categories-title"', 'id="location-title"', $address, '<iframe src="https://maps.google.com/maps', 'id="featured-title"'], false);

            $this->assertSame(1, substr_count($response->getContent(), '<iframe'));
        }
    }

    public function test_shows_the_map_placeholder_until_the_address_is_set(): void
    {
        PharmacySetting::row()->update(['address_fr' => null, 'address_ar' => null, 'google_maps_url' => null]);

        $this->get('/fr')
            ->assertOk()
            ->assertSeeInOrder(['id="location-title"', __('site.info.map_pending', locale: 'fr'), 'id="featured-title"'], false)
            ->assertDontSee('<iframe', false);
    }

    public function test_sections_alternate_light_and_tinted_backgrounds(): void
    {
        HealthTip::factory()->featured()->count(3)->create();
        Faq::factory()->count(2)->create();
        Preparation::factory()->count(4)->create();

        $bands = $this->sectionBands($this->get('/fr')->assertOk()->getContent());

        $this->assertSame(['band-cream', 'band-light', 'band-mint', 'band-light', 'band-cream', 'band-light', 'band-mint', 'band-end'], $bands);
    }

    public function test_sections_still_alternate_without_the_optional_sections(): void
    {
        $bands = $this->sectionBands($this->get('/fr')->assertOk()->getContent());

        $this->assertSame(['band-light', 'band-cream', 'band-light', 'band-mint', 'band-end'], $bands);
    }

    /**
     * Background band of each homepage section, in page order.
     *
     * @return list<string>
     */
    private function sectionBands(string $html): array
    {
        preg_match_all('/class="[^"]*\b(band-(?:light|cream|mint|end))\b/', $html, $matches);

        return $matches[1];
    }

    public function test_phone_link_uses_the_international_format(): void
    {
        PharmacySetting::row()->update(['phone' => '05 36 35 08 08']);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('href="tel:+212536350808"', false)
            ->assertSee('05 36 35 08 08');
    }

    public function test_shows_published_questions_in_order_with_faq_structured_data(): void
    {
        Faq::factory()->create(['question_fr' => 'Deuxième question ?', 'answer_fr' => 'Deuxième réponse.', 'sort_order' => 20]);
        Faq::factory()->create(['question_fr' => 'Première question ?', 'answer_fr' => 'Première réponse.', 'sort_order' => 10]);
        Faq::factory()->unpublished()->create(['question_fr' => 'Question masquée ?']);

        $this->get('/fr')
            ->assertOk()
            ->assertSeeInOrder(['Première question ?', 'Première réponse.', 'Deuxième question ?'])
            ->assertDontSee('Question masquée ?')
            ->assertSee('"@type":"FAQPage"', false);
    }

    public function test_shows_questions_in_arabic(): void
    {
        Faq::factory()->create(['question_ar' => 'هل يمكنني الحجز؟']);

        $this->get('/ar')->assertOk()->assertSee('هل يمكنني الحجز؟');
    }

    public function test_hides_the_faq_section_when_no_question_is_published(): void
    {
        Faq::factory()->unpublished()->create();

        $this->get('/fr')
            ->assertOk()
            ->assertDontSee('id="faq"', false)
            ->assertDontSee('FAQPage');
    }

    public function test_shows_three_tips_with_featured_ones_first(): void
    {
        HealthTip::factory()->create(['title_fr' => 'Conseil ordinaire A', 'sort_order' => 1]);
        HealthTip::factory()->create(['title_fr' => 'Conseil ordinaire B', 'sort_order' => 2]);
        HealthTip::factory()->create(['title_fr' => 'Conseil ordinaire C', 'sort_order' => 3]);
        HealthTip::factory()->featured()->create(['title_fr' => 'Conseil mis en avant', 'sort_order' => 50]);
        HealthTip::factory()->unpublished()->featured()->create(['title_fr' => 'Conseil masqué']);

        $this->get('/fr')
            ->assertOk()
            ->assertSeeInOrder(['Conseil mis en avant', 'Conseil ordinaire A', 'Conseil ordinaire B'])
            ->assertDontSee('Conseil ordinaire C')
            ->assertDontSee('Conseil masqué');
    }

    public function test_hides_the_tips_section_when_no_tip_is_published(): void
    {
        $this->get('/fr')
            ->assertOk()
            ->assertDontSee('id="conseils"', false);
    }
}
