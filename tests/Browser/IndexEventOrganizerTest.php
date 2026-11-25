<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Support\Facades\Auth;

it('can see the event organizer index page', function () {

    $user = User::factory()->create(['role' => 'organizer']);
    Auth::login($user);

    visit('/events')
        ->assertSee('New Event')
        ->assertPathIs('/events');
});

it('cannot see the event organizer index page if not logged in', function () {
    visit('/events')
        ->assertPathIs('/login');
});

it('must see their own events no other events', function () {

    $user = User::factory()->create(['role' => 'organizer']);
    Auth::login($user);

    $user->events()->create([
        'name' => 'My Event',
        'description' => 'This is my event.',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'category' => EventCategory::HOME_DECOR->value,
        'city' => OntarioCity::TORONTO->value,
        'location' => 'Toronto, ON',
    ]);

    $user2 = User::factory()->create(['role' => 'organizer']);
    $user2->events()->create([
        'name' => 'Other Event',
        'description' => 'This is my event.',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'category' => EventCategory::HOME_DECOR->value,
        'city' => OntarioCity::TORONTO->value,
        'location' => 'Toronto, ON',
    ]);

    visit('/events')
        ->assertSee('My Event')
        ->assertDontSee('Other Event')
        ->assertPathIs('/events');

});

it('does not show past events', function () {

    $user = User::factory()->create(['role' => 'organizer']);
    Auth::login($user);

    $user->events()->create([
        'name' => 'Past Event',
        'description' => 'This is my event.',
        'start_date' => now()->subDays(2),
        'end_date' => now()->subDays(1),
        'category' => EventCategory::HOME_DECOR->value,
        'city' => OntarioCity::TORONTO->value,
        'location' => 'Toronto, ON',
    ]);

    visit('/events')
        ->assertDontSee('Past Event')
        ->assertPathIs('/events');

});

it('shows past events link', function () {

    $user = User::factory()->create(['role' => 'organizer']);
    Auth::login($user);

    $user->events()->create([
        'name' => 'My Event',
        'description' => 'This is my event.',
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(2),
        'category' => EventCategory::HOME_DECOR->value,
        'city' => OntarioCity::TORONTO->value,
        'location' => 'Toronto, ON',
    ]);

    visit('/events')
        ->assertSee('View Past Events')
        ->assertPathIs('/events');
});

it('shows empty message when no events', function () {

    $user = User::factory()->create(['role' => 'organizer']);
    Auth::login($user);

    visit('/events')
        ->assertSee('Create your first event')
        ->assertPathIs('/events');
});
