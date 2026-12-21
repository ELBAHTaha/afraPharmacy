<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(2, true));

        return [
            'name_fr' => $name,
            'name_ar' => 'صنف '.fake()->unique()->numberBetween(1, 9999),
            'description_fr' => fake()->sentence(),
            'description_ar' => 'وصف الصنف',
            'icon' => 'leaf',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(10, 99),
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
