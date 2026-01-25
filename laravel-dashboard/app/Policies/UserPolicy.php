<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function edit(User $user): bool
    {
        return $user->roles()->where('name', 'Admin')->exists();
    }

    public function destroy(User $user): bool
    {
        return $user->roles()->where('name', 'Admin')->exists();
    }
}
