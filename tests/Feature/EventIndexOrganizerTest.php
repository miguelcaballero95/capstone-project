<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the event organizer index page', function () {
    $user = User::factory()->organizer()->create();

    $this->actingAs($user);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/index'));
});

it('returns only organizer events', function () {

    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();

    $event = createEventTest($organizer1);
    createEventTest($organizer2);

    $this->actingAs($organizer1)
        ->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/index')
            ->has('events', 1)
            ->where('events.0.id', $event->id));
});

it('returns only upcoming events', function () {
    $organizer = User::factory()->organizer()->create();

    $event = createEventTest($organizer);
    createEventTest($organizer, true);

    $this->actingAs($organizer)
        ->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/index')
            ->has('events', 1)
            ->where('events.0.id', $event->id));
});
