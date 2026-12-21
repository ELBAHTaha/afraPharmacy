<?php

namespace App\Policies;

use App\Models\HealthTip;
use App\Models\User;

/**
 * Health tips can only be managed by administrators.
 */
class HealthTipPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, HealthTip $healthTip): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, HealthTip $healthTip): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, HealthTip $healthTip): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, HealthTip $healthTip): bool
    {
        return false;
    }

    public function forceDelete(User $user, HealthTip $healthTip): bool
    {
        return false;
    }
}
