<?php

use App\Models\User;

it('redirects organizers to the dashboard events page', function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->get(route('events.index'))
        ->assertRedirect(route('dashboard.events.index'));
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
