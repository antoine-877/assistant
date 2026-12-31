<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $user, User $account): bool
    {
        return $user->id === $account->id;
    }
}
