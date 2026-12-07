<?php

use App\Models\Event;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('returns only organizer events', function () {
    $organizer = User::factory()->organizer()->create();
    $otherOrganizer = User::factory()->organizer()->create();

    $organizerEvent = Event::factory()->for($organizer)->create();
    Event::factory()->for($otherOrganizer)->create();

    $this->actingAs($organizer)
        ->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/index')
            ->has('events', 1)
            ->where('events.0.id', $organizerEvent->id));
});

it('returns only upcoming events', function () {
    $organizer = User::factory()->organizer()->create();

    $upcomingEvent = Event::factory()->for($organizer)->create([
        'start_date' => now()->addDay()->toDateString(),
        'end_date' => now()->addDays(2)->toDateString(),
    ]);

    Event::factory()->for($organizer)->create([
        'start_date' => now()->subDays(3)->toDateString(),
        'end_date' => now()->subDay()->toDateString(),
    ]);

    $this->actingAs($organizer)
        ->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/index')
            ->has('events', 1)
            ->where('events.0.id', $upcomingEvent->id));
});
