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
