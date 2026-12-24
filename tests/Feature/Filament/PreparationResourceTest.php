<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Preparations\Pages\CreatePreparation;
use App\Filament\Resources\Preparations\Pages\EditPreparation;
use App\Filament\Resources\Preparations\Pages\ListPreparations;
use App\Models\Preparation;
use App\Models\User;
use Database\Seeders\PreparationSeeder;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PreparationResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_open_the_preparations_screen(): void
    {
        Preparation::factory()->create(['title_fr' => 'Préparation mycose']);

        $this->actingAs(User::factory()->create())->get('/admin/preparations')->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/preparations')
            ->assertOk()
            ->assertSee('Préparation mycose');
    }

    public function test_admin_creates_a_preparation_with_a_photo_and_a_generated_slug(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreatePreparation::class)
            ->fillForm([
                'title_fr' => 'Préparation acné',
                'title_ar' => 'مستحضر حب الشباب',
                'summary_fr' => 'Pour les peaux à imperfections.',
                'summary_ar' => 'للبشرة المعرضة للحبوب.',
                'body_fr' => 'Demandez conseil au pharmacien.',
                'body_ar' => 'اطلبوا نصيحة الصيدلي.',
                'icon' => 'smile',
                'image' => UploadedFile::fake()->image('pot.jpg', 600, 400),
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $preparation = Preparation::query()->sole();
        $this->assertSame('preparation-acne', $preparation->slug);
        Storage::disk('public')->assertExists($preparation->image);
    }

    public function test_create_requires_texts_in_both_languages_and_a_known_icon(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreatePreparation::class)
            ->fillForm(['icon' => 'not-an-icon'])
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

        $this->assertDatabaseCount(Preparation::class, 0);
    }

    public function test_admin_edits_a_preparation_and_the_page_keeps_its_address(): void
    {
        $this->seed(PreparationSeeder::class);
        $this->actingAs(User::factory()->admin()->create());
        $preparation = Preparation::query()->where('slug', 'mycose')->sole();

        Livewire::test(EditPreparation::class, ['record' => $preparation->getRouteKey()])
            ->fillForm(['title_fr' => 'Préparation anti-mycose', 'body_fr' => 'Nouveau texte du pharmacien.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/fr/preparations/mycose')
            ->assertOk()
            ->assertSee('Préparation anti-mycose')
            ->assertSee('Nouveau texte du pharmacien.');
    }

    public function test_deleting_a_preparation_removes_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('preparations/pot.webp', 'photo');
        $preparation = Preparation::factory()->create(['image' => 'preparations/pot.webp']);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(EditPreparation::class, ['record' => $preparation->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertModelMissing($preparation);
        Storage::disk('public')->assertMissing('preparations/pot.webp');
    }

    public function test_replacing_the_photo_removes_the_old_one(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('preparations/old.webp', 'photo');
        $preparation = Preparation::factory()->create(['image' => 'preparations/old.webp']);

        $preparation->update(['image' => 'preparations/new.webp']);

        Storage::disk('public')->assertMissing('preparations/old.webp');
    }

    public function test_admin_hides_a_preparation_from_the_list(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $preparation = Preparation::factory()->create();

        Livewire::test(ListPreparations::class)
            ->call('updateTableColumnState', 'is_published', (string) $preparation->getKey(), false);

        $this->assertFalse($preparation->fresh()->is_published);
    }
}
