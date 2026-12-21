<?php

namespace Tests\Feature\Console\Commands;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_a_verified_administrator(): void
    {
        $this->artisan('pharmacy:create-admin', ['--name' => 'Pharmacien', '--email' => 'pharmacien@example.test'])
            ->expectsQuestion('Mot de passe', 'Nador-Afra-2026')
            ->expectsQuestion('Confirmez le mot de passe', 'Nador-Afra-2026')
            ->assertSuccessful();

        $user = User::query()->where('email', 'pharmacien@example.test')->sole();
        $this->assertTrue($user->isAdmin());
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('Nador-Afra-2026', $user->password));
    }

    public function test_resets_the_password_of_an_existing_account(): void
    {
        $user = User::factory()->admin()->create(['email' => 'pharmacien@example.test']);

        $this->artisan('pharmacy:create-admin', ['--email' => 'pharmacien@example.test'])
            ->expectsQuestion('Nouveau mot de passe', 'Nouveau-Secret-2027')
            ->expectsQuestion('Confirmez le mot de passe', 'Nouveau-Secret-2027')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('Nouveau-Secret-2027', $user->refresh()->password));
        $this->assertDatabaseCount(User::class, 1);
    }

    public function test_rejects_a_short_password(): void
    {
        $this->artisan('pharmacy:create-admin', ['--name' => 'Pharmacien', '--email' => 'pharmacien@example.test'])
            ->expectsQuestion('Mot de passe', 'court1')
            ->expectsQuestion('Confirmez le mot de passe', 'court1')
            ->assertFailed();

        $this->assertDatabaseCount(User::class, 0);
    }

    public function test_rejects_a_password_confirmation_that_does_not_match(): void
    {
        $this->artisan('pharmacy:create-admin', ['--name' => 'Pharmacien', '--email' => 'pharmacien@example.test'])
            ->expectsQuestion('Mot de passe', 'Nador-Afra-2026')
            ->expectsQuestion('Confirmez le mot de passe', 'Autre-Chose-2026')
            ->assertFailed();

        $this->assertDatabaseCount(User::class, 0);
    }
}
