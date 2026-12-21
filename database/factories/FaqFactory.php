<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question_fr' => rtrim(fake()->unique()->sentence(6), '.').' ?',
            'question_ar' => 'سؤال '.fake()->unique()->numberBetween(1, 9999).'؟',
            'answer_fr' => fake()->paragraph(),
            'answer_ar' => 'جواب السؤال',
            'is_published' => true,
            'sort_order' => fake()->numberBetween(10, 99),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
