<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_login_page_is_available(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_there_is_no_public_registration(): void
    {
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_non_admin_users_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admins_can_open_every_admin_page(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach (['/admin', '/admin/products', '/admin/products/create', '/admin/categories', '/admin/questions', '/admin/questions/create', '/admin/conseils', '/admin/conseils/create', '/admin/parametres'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $this->expectException(MassAssignmentException::class);

        User::create([
            'name' => 'Visiteur',
            'email' => 'visiteur@example.test',
            'password' => 'un-mot-de-passe-123',
            'is_admin' => true,
        ]);
    }
}
