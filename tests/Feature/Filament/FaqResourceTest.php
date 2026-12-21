<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FaqResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_a_bilingual_question(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateFaq::class)
            ->fillForm([
                'question_fr' => 'Livrez-vous à domicile ?',
                'question_ar' => 'هل توصلون إلى المنزل؟',
                'answer_fr' => 'Contactez-nous pour en parler.',
                'answer_ar' => 'تواصلوا معنا.',
                'is_published' => true,
                'sort_order' => 5,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Faq::class, [
            'question_fr' => 'Livrez-vous à domicile ?',
            'question_ar' => 'هل توصلون إلى المنزل؟',
            'is_published' => true,
            'sort_order' => 5,
        ]);
    }

    public function test_create_requires_questions_and_answers_in_both_languages(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateFaq::class)
            ->fillForm(['question_fr' => '', 'question_ar' => '', 'answer_fr' => '', 'answer_ar' => ''])
            ->call('create')
            ->assertHasFormErrors([
                'question_fr' => 'required',
                'question_ar' => 'required',
                'answer_fr' => 'required',
                'answer_ar' => 'required',
            ]);

        $this->assertDatabaseCount(Faq::class, 0);
    }

    public function test_admin_hides_a_question(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $faq = Faq::factory()->create();

        Livewire::test(EditFaq::class, ['record' => $faq->getRouteKey()])
            ->fillForm(['is_published' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertFalse($faq->fresh()->is_published);
    }
}
