<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\HealthTips\Pages\CreateHealthTip;
use App\Filament\Resources\HealthTips\Pages\EditHealthTip;
use App\Models\HealthTip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HealthTipResourceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validTip(): array
    {
        return [
            'title_fr' => 'Bien s’hydrater en été',
            'title_ar' => 'شرب الماء في الصيف',
            'summary_fr' => 'Buvez régulièrement, sans attendre la soif.',
            'summary_ar' => 'اشربوا الماء بانتظام.',
            'body_fr' => "L’eau est essentielle.\n\n- Buvez souvent",
            'body_ar' => 'الماء ضروري.',
            'icon' => 'droplets',
            'is_published' => true,
            'is_featured' => true,
            'sort_order' => 10,
        ];
    }

    public function test_admin_creates_a_bilingual_tip_with_a_generated_slug(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateHealthTip::class)
            ->fillForm($this->validTip())
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(HealthTip::class, [
            'title_fr' => 'Bien s’hydrater en été',
            'title_ar' => 'شرب الماء في الصيف',
            'icon' => 'droplets',
            'is_featured' => true,
            'slug' => 'bien-shydrater-en-ete',
        ]);
    }

    public function test_a_second_tip_with_the_same_title_gets_a_distinct_slug(): void
    {
        HealthTip::factory()->create(['title_fr' => 'Bien s’hydrater en été']);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateHealthTip::class)
            ->fillForm($this->validTip())
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(HealthTip::class, ['slug' => 'bien-shydrater-en-ete-2']);
    }

    public function test_create_requires_texts_in_both_languages_and_a_known_icon(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateHealthTip::class)
            ->fillForm([
                'title_fr' => '', 'title_ar' => '',
                'summary_fr' => '', 'summary_ar' => '',
                'body_fr' => '', 'body_ar' => '',
                'icon' => 'not-an-icon',
            ])
            ->call('create')
            ->assertHasFormErrors([
                'title_fr' => 'required',
                'title_ar' => 'required',
                'summary_fr' => 'required',
                'summary_ar' => 'required',
                'body_fr' => 'required',
                'body_ar' => 'required',
                'icon' => 'in',
            ]);

        $this->assertDatabaseCount(HealthTip::class, 0);
    }

    public function test_create_rejects_a_summary_over_300_characters(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateHealthTip::class)
            ->fillForm(['summary_fr' => str_repeat('a', 301)])
            ->call('create')
            ->assertHasFormErrors(['summary_fr' => 'max']);
    }

    public function test_admin_hides_a_tip(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $tip = HealthTip::factory()->create();

        Livewire::test(EditHealthTip::class, ['record' => $tip->getRouteKey()])
            ->fillForm(['is_published' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertFalse($tip->fresh()->is_published);
    }
}
