<?php

use App\Models\User;

it('loads the home page', function () {
    $this->get('/')
        ->assertStatus(200);
});

it('redirects to events page if user is logged in', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->get('/')
        ->assertRedirect('/events');
});
