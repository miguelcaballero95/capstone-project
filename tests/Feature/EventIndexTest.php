<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the events page for organizers', function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->get(route('events.index'))
        ->assertOk();
});

it('loads the event vendor index page', function () {
    $user = User::factory()->vendor()->create();

    $this->actingAs($user);

    $this->get(route('events.index'))
        ->assertStatus(200);
});

it('loads the events page for guests', function () {
    $this->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('events/vendor/index'));
});
