<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * There is no public registration: administrator accounts are created (or their password reset)
 * from the server command line only.
 */
#[Signature('pharmacy:create-admin {--name= : Full name} {--email= : Login e-mail address}')]
#[Description('Create an administrator account for /admin, or reset the password of an existing one')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $email = $this->option('email') ?: text(
            label: 'Adresse e-mail de connexion',
            required: true,
            validate: ['email' => 'email:rfc'],
        );

        $existing = User::query()->where('email', $email)->first();

        $name = $this->option('name') ?: ($existing?->name ?? text(
            label: 'Nom complet',
            default: 'Pharmacien',
            required: true,
        ));

        $password = password(
            label: $existing ? 'Nouveau mot de passe' : 'Mot de passe',
            required: true,
            hint: 'Au moins 12 caractères, avec lettres et chiffres.',
        );

        $confirmation = password(label: 'Confirmez le mot de passe', required: true);

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirmation],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email:rfc', 'max:255'],
                'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $user = $existing ?? new User;
        $user->fill(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->forceFill(['is_admin' => true, 'email_verified_at' => now()])->save();

        $this->components->info($existing
            ? "Mot de passe mis à jour pour {$email}."
            : "Administrateur {$email} créé. Connexion : ".url('/admin'));

        return self::SUCCESS;
    }
}
