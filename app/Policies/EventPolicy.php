<?php

namespace App\Policies;

use App\Models\User;

class EventPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'organizer';
    }
}
