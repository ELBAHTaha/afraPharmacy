<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Category;
use App\Models\PharmacySetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_lists_published_products_only(): void
    {
        $visible = Product::factory()->create(['name_fr' => 'Crème visible']);
        $draft = Product::factory()->unpublished()->create(['name_fr' => 'Crème brouillon']);

        $this->get('/fr/produits')
            ->assertOk()
            ->assertSee($visible->name_fr)
            ->assertDontSee($draft->name_fr);
    }

    public function test_catalogue_hides_products_of_hidden_categories(): void
    {
        $product = Product::factory()
            ->for(Category::factory()->hidden())
            ->create(['name_fr' => 'Produit masqué']);

        $this->get('/fr/produits')
            ->assertOk()
            ->assertDontSee($product->name_fr);
    }

    public function test_catalogue_filters_by_category(): void
    {
        $skinCare = Category::factory()->create(['slug' => 'soins-de-la-peau']);
        $inCategory = Product::factory()->for($skinCare)->create(['name_fr' => 'Sérum éclat']);
        $elsewhere = Product::factory()->create(['name_fr' => 'Biberon souple']);

        $this->get('/fr/produits?categorie=soins-de-la-peau')
            ->assertOk()
            ->assertSee($inCategory->name_fr)
            ->assertDontSee($elsewhere->name_fr);
    }

    public function test_catalogue_searches_french_and_arabic_names(): void
    {
        Product::factory()->create(['name_fr' => 'Vitamine C', 'name_ar' => 'فيتامين سي']);
        Product::factory()->create(['name_fr' => 'Thermomètre', 'name_ar' => 'ميزان حرارة']);

        $this->get('/fr/produits?q=vitamine')
            ->assertOk()
            ->assertSee('Vitamine C')
            ->assertDontSee('Thermomètre');

        $this->get('/ar/produits?q='.urlencode('ميزان'))
            ->assertOk()
            ->assertSee('ميزان حرارة')
            ->assertDontSee('فيتامين سي');
    }

    public function test_search_treats_wildcard_characters_literally(): void
    {
        Product::factory()->create(['name_fr' => 'Crème hydratante']);

        $this->get('/fr/produits?q=%25')
            ->assertOk()
            ->assertDontSee('Crème hydratante');
    }

    public function test_catalogue_sorts_by_ascending_price(): void
    {
        Product::factory()->create(['name_fr' => 'Produit cher', 'price' => 300]);
        Product::factory()->create(['name_fr' => 'Produit abordable', 'price' => 20]);

        $this->get('/fr/produits?tri=price_asc')
            ->assertOk()
            ->assertSeeInOrder(['Produit abordable', 'Produit cher']);
    }

    public function test_catalogue_sorts_by_descending_price(): void
    {
        Product::factory()->create(['name_fr' => 'Produit abordable', 'price' => 20]);
        Product::factory()->create(['name_fr' => 'Produit cher', 'price' => 300]);

        $this->get('/fr/produits?tri=price_desc')
            ->assertOk()
            ->assertSeeInOrder(['Produit cher', 'Produit abordable']);
    }

    public function test_price_sorts_list_products_without_a_price_last(): void
    {
        Product::factory()->withoutPrice()->create(['name_fr' => 'Produit sans prix']);
        Product::factory()->create(['name_fr' => 'Produit cher', 'price' => 300]);
        Product::factory()->create(['name_fr' => 'Produit abordable', 'price' => 20]);

        $this->get('/fr/produits?tri=price_asc')
            ->assertOk()
            ->assertSeeInOrder(['Produit abordable', 'Produit cher', 'Produit sans prix']);

        $this->get('/fr/produits?tri=price_desc')
            ->assertOk()
            ->assertSeeInOrder(['Produit cher', 'Produit abordable', 'Produit sans prix']);
    }

    public function test_catalogue_shows_price_on_request_for_products_without_a_price(): void
    {
        Product::factory()->withoutPrice()->create(['name_fr' => 'Lecteur de glycémie']);

        $this->get('/fr/produits')->assertOk()->assertSee('Prix sur demande');
        $this->get('/ar/produits')->assertOk()->assertSee('السعر عند الطلب');
    }

    public function test_product_without_a_price_asks_for_it_on_whatsapp(): void
    {
        PharmacySetting::current()->update(['whatsapp_number' => '06 12 34 56 78']);
        $product = Product::factory()->withoutPrice()->create(['name_fr' => 'Tensiomètre bras']);

        $this->get("/fr/produits/{$product->slug}")
            ->assertOk()
            ->assertSee('Prix sur demande')
            ->assertDontSee('Prix affiché')
            ->assertDontSee('"offers"', false);

        $message = urldecode($product->whatsappUrl(PharmacySetting::current(), 'fr'));

        $this->assertStringContainsString('connaître le prix', $message);
        $this->assertStringContainsString('Tensiomètre bras', $message);
        $this->assertStringNotContainsString('Prix affiché', $message);
    }

    public function test_product_with_a_price_keeps_its_offer_in_structured_data(): void
    {
        $product = Product::factory()->create(['price' => 89]);

        $this->get("/fr/produits/{$product->slug}")
            ->assertOk()
            ->assertSee('"offers"', false)
            ->assertSee('"price":"89.00"', false);
    }

    public function test_catalogue_ignores_unknown_query_values(): void
    {
        Product::factory()->create(['name_fr' => 'Produit toujours listé']);

        $this->get('/fr/produits?tri=drop&categorie=inconnue&q[]=x')
            ->assertOk()
            ->assertSee('Produit toujours listé');
    }

    public function test_product_page_shows_price_and_prefilled_whatsapp_enquiry(): void
    {
        PharmacySetting::current()->update(['whatsapp_number' => '06 12 34 56 78']);
        $product = Product::factory()->create(['name_fr' => 'Gel lavant', 'price' => 89]);

        $this->get("/fr/produits/{$product->slug}")
            ->assertOk()
            ->assertSee('Gel lavant')
            ->assertSee('89 MAD')
            ->assertSee('https://wa.me/212612345678?text=', false);
    }

    public function test_product_page_shows_arabic_content_and_currency(): void
    {
        $product = Product::factory()->create(['name_ar' => 'جل منظف', 'price' => 89]);

        $this->get("/ar/produits/{$product->slug}")
            ->assertOk()
            ->assertSee('جل منظف')
            ->assertSee('89 درهم');
    }

    public function test_unpublished_product_page_returns_404_for_visitors(): void
    {
        $product = Product::factory()->unpublished()->create();

        $this->get("/fr/produits/{$product->slug}")->assertNotFound();
    }

    public function test_product_in_hidden_category_returns_404_for_visitors(): void
    {
        $product = Product::factory()->for(Category::factory()->hidden())->create();

        $this->get("/fr/produits/{$product->slug}")->assertNotFound();
    }

    public function test_unpublished_product_page_returns_404_for_non_admin_users(): void
    {
        $product = Product::factory()->unpublished()->create();

        $this->actingAs(User::factory()->create())
            ->get("/fr/produits/{$product->slug}")
            ->assertNotFound();
    }

    public function test_admin_can_preview_an_unpublished_product(): void
    {
        $product = Product::factory()->unpublished()->create(['name_fr' => 'Brouillon à vérifier']);

        $this->actingAs(User::factory()->admin()->create())
            ->get("/fr/produits/{$product->slug}")
            ->assertOk()
            ->assertSee('Brouillon à vérifier');
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/fr/produits/inconnu')->assertNotFound();
    }
}
