<?php

namespace App\Policies;

use App\Models\Preparation;
use App\Models\User;

/**
 * Preparations can only be managed by administrators.
 */
class PreparationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Preparation $preparation): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Preparation $preparation): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Preparation $preparation): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Preparation $preparation): bool
    {
        return false;
    }

    public function forceDelete(User $user, Preparation $preparation): bool
    {
        return false;
    }
}
