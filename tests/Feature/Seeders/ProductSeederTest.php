<?php

namespace Tests\Feature\Seeders;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(CategorySeeder::class);
    }

    public function test_seeds_published_real_products_in_each_of_the_four_categories(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertSame(4, Category::query()->count());

        foreach (Category::query()->withCount('products')->get() as $category) {
            $this->assertGreaterThanOrEqual(4, $category->products_count, "Category {$category->slug} has too few products.");
        }

        $this->assertFalse(Product::query()->where('is_demo', true)->exists());
        $this->assertFalse(Product::query()->where('is_published', false)->exists());
        $this->assertTrue(Product::query()->where('is_featured', true)->exists());
    }

    public function test_every_product_has_both_names_no_price_and_a_stored_photo(): void
    {
        $this->seed(ProductSeeder::class);

        foreach (Product::all() as $product) {
            $this->assertNotEmpty($product->name_ar, "{$product->name_fr} has no Arabic name.");
            $this->assertNotEmpty($product->description_ar, "{$product->name_fr} has no Arabic description.");
            $this->assertNull($product->price);
            $this->assertNotNull($product->image);
            Storage::disk('public')->assertExists($product->image);
        }
    }

    public function test_running_again_keeps_the_pharmacist_changes(): void
    {
        $this->seed(ProductSeeder::class);
        $count = Product::query()->count();
        $product = Product::query()->first();
        $product->update(['price' => 149, 'is_published' => false]);

        $this->seed(ProductSeeder::class);

        $this->assertSame($count, Product::query()->count());
        $this->assertSame('149.00', $product->fresh()->price);
        $this->assertFalse($product->fresh()->is_published);
    }

    public function test_running_again_does_not_restore_a_removed_photo(): void
    {
        $this->seed(ProductSeeder::class);
        $product = Product::query()->first();
        $product->update(['image' => null]);

        $this->seed(ProductSeeder::class);

        $this->assertNull($product->fresh()->image);
    }
}
