<?php

namespace Database\Factories;

use App\Models\HealthTip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HealthTip>
 */
class HealthTipFactory extends Factory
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
            'title_ar' => 'نصيحة '.fake()->unique()->numberBetween(1, 9999),
            'summary_fr' => fake()->sentence(12),
            'summary_ar' => 'ملخص النصيحة',
            'body_fr' => fake()->paragraph()."\n\n- ".fake()->sentence()."\n- ".fake()->sentence(),
            'body_ar' => 'نص النصيحة',
            'icon' => 'heart-pulse',
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(10, 99),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
