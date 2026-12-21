<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_a_bilingual_product(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name_fr' => 'Crème réparatrice',
                'name_ar' => 'كريم مرمم',
                'description_fr' => 'Pour peaux sèches.',
                'price' => '79.50',
                'category_id' => $category->id,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Product::class, [
            'name_fr' => 'Crème réparatrice',
            'name_ar' => 'كريم مرمم',
            'price' => '79.50',
            'category_id' => $category->id,
            'is_published' => true,
            'slug' => 'creme-reparatrice',
        ]);
    }

    public function test_create_requires_names_and_category(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateProduct::class)
            ->fillForm(['name_fr' => '', 'name_ar' => '', 'price' => '', 'category_id' => null])
            ->call('create')
            ->assertHasFormErrors([
                'name_fr' => 'required',
                'name_ar' => 'required',
                'category_id' => 'required',
            ])
            ->assertHasNoFormErrors(['price']);

        $this->assertDatabaseCount(Product::class, 0);
    }

    public function test_admin_creates_a_product_without_a_price(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name_fr' => 'Lecteur de glycémie',
                'name_ar' => 'جهاز قياس السكر',
                'price' => '',
                'category_id' => $category->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertNull(Product::query()->sole()->price);
    }

    public function test_create_rejects_a_negative_price(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateProduct::class)
            ->fillForm(['price' => '-5'])
            ->call('create')
            ->assertHasFormErrors(['price' => 'min']);
    }

    public function test_admin_updates_price_and_unpublishes(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $product = Product::factory()->create(['price' => 50]);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['price' => '65', 'is_published' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $product->refresh();
        $this->assertSame('65.00', $product->price);
        $this->assertFalse($product->is_published);
    }

    public function test_delete_demo_products_action_keeps_real_products(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $demo = Product::factory()->create(['is_demo' => true]);
        $real = Product::factory()->create();

        Livewire::test(ListProducts::class)
            ->callAction('deleteDemoProducts');

        $this->assertModelMissing($demo);
        $this->assertModelExists($real);
    }
}
