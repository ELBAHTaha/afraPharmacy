<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\ManagePharmacySettings;
use App\Models\PharmacySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManagePharmacySettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_saves_settings_and_the_site_shows_them(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ManagePharmacySettings::class)
            ->fillForm([
                'pharmacy_name' => 'Pharmacie Afra',
                'pharmacist_name_fr' => 'Nasrin Arigui',
                'whatsapp_number' => '06 12 34 56 78',
                'address_fr' => '12 rue Exemple, Nador',
                'opening_hours_fr' => 'Lundi – Samedi : 9h00 – 20h00',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('212612345678', PharmacySetting::current()->whatsapp_number);

        $this->get('/fr')
            ->assertOk()
            ->assertSee('12 rue Exemple, Nador')
            ->assertSee('Lundi – Samedi : 9h00 – 20h00')
            ->assertSee('Dr Nasrin Arigui')
            ->assertSee('https://wa.me/212612345678', false);
    }

    public function test_rejects_an_invalid_whatsapp_number(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ManagePharmacySettings::class)
            ->fillForm(['whatsapp_number' => 'appelez-nous'])
            ->call('save')
            ->assertHasFormErrors(['whatsapp_number' => 'regex']);
    }

    public function test_requires_the_pharmacy_name(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ManagePharmacySettings::class)
            ->fillForm(['pharmacy_name' => ''])
            ->call('save')
            ->assertHasFormErrors(['pharmacy_name' => 'required'])
            ->assertSee('Le champ nom de la pharmacie est obligatoire.');
    }

    public function test_non_admin_users_cannot_save_settings(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManagePharmacySettings::class)->assertForbidden();
    }
}
