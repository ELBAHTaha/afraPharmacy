<?php

namespace Database\Factories;

use App\Models\Preparation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Preparation>
 */
class PreparationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title_fr' => ucfirst(fake()->unique()->words(4, true)),
            'title_ar' => 'مستحضر '.fake()->unique()->numberBetween(1, 9999),
            'summary_fr' => fake()->sentence(12),
            'summary_ar' => 'ملخص المستحضر',
            'body_fr' => fake()->paragraph()."\n\n- ".fake()->sentence()."\n- ".fake()->sentence(),
            'body_ar' => 'نص المستحضر',
            'icon' => 'leaf',
            'is_published' => true,
            'sort_order' => fake()->numberBetween(10, 99),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
