<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('allows an organizer to visit the event creation page', function () {
    $user = User::factory()->create(['role' => 'organizer']);
    Auth::login($user);

    visit('/events/create')
        ->assertPathIs('/events/create')
        ->assertSee('Create Event');
});

it('forbids a vendor from visiting the event creation page', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    Auth::login($user);

    visit('/events/create')
        ->assertSee('403');
});
