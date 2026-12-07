<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'vendor';
    }

    public function update(User $user, Application $application): bool
    {
        return $user->role === 'vendor' && $application->user_id === $user->id;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $user->role === 'organizer' && $application->stand->event->user_id === $user->id;
    }

    public function delete(User $user, Application $application): bool
    {
        return $user->role === 'vendor' && $application->user_id === $user->id;
    }
}
