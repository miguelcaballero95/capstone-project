<?php

use App\Models\User;

it('loads the event organizer index page', function () {
    $user = User::factory()->organizer()->create();

    $this->actingAs($user);

    $this->get(route('events.index'))
        ->assertStatus(200);
});

it('loads the event vendor index page', function () {
    $user = User::factory()->vendor()->create();

    $this->actingAs($user);

    $this->get(route('events.index'))
        ->assertStatus(200);
});

it('redirects if the user is not logged in', function () {
    $this->get(route('events.index'))
        ->assertRedirect(route('login'));
});

it('sends stand counts and setup state to organizers', function () {
    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();

    $complete = createCompleteEventTest($organizer);
    $complete->update(['start_date' => now()->addDays(1), 'end_date' => now()->addDays(2)]);
    $takenStand = $complete->stands->first();

    $vendor->applications()->create([
        'stand_id' => $takenStand->id,
        'message' => 'Approved application',
        'status' => 'approved',
    ]);

    $incomplete = createEventTest($organizer);
    $incomplete->update(['start_date' => now()->addDays(10), 'end_date' => now()->addDays(11)]);

    $this->actingAs($organizer)
        ->get(route('events.index'))
        ->assertInertia(fn ($page) => $page
            ->component('events/organizer/index')
            ->has('events', 2)
            ->where('events.0.stands_count', 2)
            ->where('events.0.taken_stands_count', 1)
            ->where('events.0.is_complete', true)
            ->where('events.1.stands_count', 0)
            ->where('events.1.is_complete', false)
        );
});
