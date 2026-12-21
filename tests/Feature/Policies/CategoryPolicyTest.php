<?php

namespace Tests\Feature\Policies;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_an_empty_custom_category(): void
    {
        $category = Category::factory()->create(['slug' => 'hygiene']);

        $this->assertTrue(User::factory()->admin()->create()->can('delete', $category));
    }

    public function test_core_categories_cannot_be_deleted(): void
    {
        $category = Category::factory()->create(['slug' => 'bebe-enfants']);

        $this->assertFalse(User::factory()->admin()->create()->can('delete', $category));
    }

    public function test_categories_with_products_cannot_be_deleted(): void
    {
        $category = Category::factory()->create(['slug' => 'hygiene']);
        Product::factory()->for($category)->create();

        $this->assertFalse(User::factory()->admin()->create()->can('delete', $category));
    }

    public function test_non_admin_users_cannot_manage_categories(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['slug' => 'hygiene']);

        $this->assertFalse($user->can('viewAny', Category::class));
        $this->assertFalse($user->can('update', $category));
        $this->assertFalse($user->can('delete', $category));
    }

    public function test_model_refuses_to_delete_a_core_category_even_without_the_policy(): void
    {
        $category = Category::factory()->create(['slug' => 'complements-alimentaires']);

        $this->expectException(\LogicException::class);

        $category->delete();
    }
}
