<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function view(User $user, Event $event): bool
    {
        return $user->role === 'vendor' || $event->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'organizer';
    }

    public function update(User $user, Event $event): bool
    {
        return $this->create($user) && $event->user_id === $user->id;
    }
}
