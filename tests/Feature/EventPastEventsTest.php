<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the past events page', function () {

    $user = User::factory()->organizer()->create();

    $this->actingAs($user);
    createEventTest($user, true);

    $this->get(route('events.past'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/past-events')
            ->has('events', 1));
});

it('forbids access to past events for non-organizers', function () {

    $user = User::factory()->vendor()->create();

    $this->actingAs($user);

    $this->get(route('events.past'))
        ->assertForbidden();
});

it('redirects guests to login page when accessing past events', function () {

    $this->get(route('events.past'))
        ->assertRedirect(route('login'));
});

it('returns only past events', function () {

    $organizer = User::factory()->organizer()->create();

    $pastEvent = createEventTest($organizer, true);
    createEventTest($organizer);

    $this->actingAs($organizer)
        ->get(route('events.past'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/organizer/past-events')
            ->has('events', 1)
            ->where('events.0.id', $pastEvent->id));
});
