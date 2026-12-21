<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name_fr' => ucfirst(fake()->unique()->words(3, true)),
            'name_ar' => 'منتج '.fake()->unique()->numberBetween(1, 99999),
            'description_fr' => fake()->sentence(),
            'description_ar' => 'وصف المنتج',
            'price' => fake()->randomFloat(2, 10, 500),
            'image' => null,
            'is_published' => true,
            'is_featured' => false,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function withoutPrice(): static
    {
        return $this->state(fn () => ['price' => null]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
