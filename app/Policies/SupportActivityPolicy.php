<?php

namespace App\Policies;

use App\Models\SupportActivity;
use App\Models\User;

class SupportActivityPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, SupportActivity $activity): bool
    {
        return $user->isAdmin();
    }
}
