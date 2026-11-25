<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Support\Facades\Auth;

it('can visit the event index page', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    Auth::login($user);
    visit('/events')
        ->assertSee('Upcoming Events');
});

it('can see the filters form', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    Auth::login($user);
    visit('/events')
        ->assertSee('Category')
        ->assertSee('Location')
        ->assertSee('Filter');
});

it('can see the search form', function () {
    $user = User::factory()->create(['role' => 'vendor']);
    Auth::login($user);
    visit('/events')
        ->assertSee('Search');
});

it('must show all events created by many organizers', function () {
    $organizer1 = User::factory()->create(['role' => 'organizer']);
    $organizer2 = User::factory()->create(['role' => 'organizer']);
    $organizer1->events()->create([
        'name' => 'Event 1',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);
    $organizer2->events()->create([
        'name' => 'Event 2',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);

    $vendor = User::factory()->create(['role' => 'vendor']);
    Auth::login($vendor);

    visit('/events')
        ->assertSee('Event 1')
        ->assertSee('Event 2');
});

it('must filter events by category', function () {
    $organizer1 = User::factory()->create(['role' => 'organizer']);
    $organizer2 = User::factory()->create(['role' => 'organizer']);
    $organizer1->events()->create([
        'name' => 'Event 1',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);
    $organizer2->events()->create([
        'name' => 'Event 2',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);

    $vendor = User::factory()->create(['role' => 'vendor']);
    Auth::login($vendor);

    visit('/events')
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->click('Filter')
        ->assertPathIs('/events')
        ->assertSee('Event 1')
        ->assertDontSee('Event 2');
});

it('must filter events by city', function () {
    $organizer1 = User::factory()->create(['role' => 'organizer']);
    $organizer2 = User::factory()->create(['role' => 'organizer']);
    $organizer1->events()->create([
        'name' => 'Event 1',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);
    $organizer2->events()->create([
        'name' => 'Event 2',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::TORONTO->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);

    $vendor = User::factory()->create(['role' => 'vendor']);
    Auth::login($vendor);

    visit('/events')
        ->click('#city')
        ->click('[role="option"]:has-text("Hamilton")')
        ->click('Filter')
        ->assertPathIs('/events')
        ->assertSee('Event 1')
        ->assertDontSee('Event 2');
});

it('must filter events by category and city', function () {
    $organizer1 = User::factory()->create(['role' => 'organizer']);
    $organizer2 = User::factory()->create(['role' => 'organizer']);
    $organizer1->events()->create([
        'name' => 'Event 1',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);
    $organizer2->events()->create([
        'name' => 'Event 2',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::TORONTO->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);

    $vendor = User::factory()->create(['role' => 'vendor']);
    Auth::login($vendor);

    visit('/events')
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->click('#city')
        ->click('[role="option"]:has-text("Hamilton")')
        ->click('Filter')
        ->assertPathIs('/events')
        ->assertSee('Event 1')
        ->assertDontSee('Event 2');
});

it('must filter events by search', function () {
    $organizer1 = User::factory()->create(['role' => 'organizer']);
    $organizer2 = User::factory()->create(['role' => 'organizer']);
    $organizer1->events()->create([
        'name' => 'Event 1',
        'description' => 'Description for Event 1',
        'location' => 'Location 1',
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);
    $organizer2->events()->create([
        'name' => 'Event 2',
        'description' => 'Description for Event 2',
        'location' => 'Location 1',
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::TORONTO->value,
        'start_date' => now()->addDays(5),
        'end_date' => now()->addDays(6),
    ]);

    $vendor = User::factory()->create(['role' => 'vendor']);
    Auth::login($vendor);

    visit('/events')
        ->fill('search', 'Event 1')
        ->click('Search')
        ->assertSee('Event 1')
        ->assertDontSee('Event 2');
});

it('shows a message when no events are found', function () {
    $vendor = User::factory()->create(['role' => 'vendor']);
    Auth::login($vendor);

    visit('/events')
        ->assertSee('No events yet');
});
