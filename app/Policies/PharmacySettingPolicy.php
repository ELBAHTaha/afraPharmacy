<?php

namespace App\Policies;

use App\Models\PharmacySetting;
use App\Models\User;

/**
 * The pharmacy information can only be edited by administrators.
 */
class PharmacySettingPolicy
{
    public function view(User $user, PharmacySetting $pharmacySetting): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, PharmacySetting $pharmacySetting): bool
    {
        return $user->isAdmin();
    }
}
