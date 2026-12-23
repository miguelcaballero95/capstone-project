<?php

use App\Models\User;

it('loads the event creation page for organizer', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/dashboard/events/create')
        ->assertPathIs('/dashboard/events/create')
        ->assertSee('Create event');
});

it('forbids a vendor from visiting the event creation page', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/dashboard/events/create')
        ->assertSee('403');
});

it('redirects a guest to the login page when trying to visit the event creation page', function () {
    visit('/dashboard/events/create')
        ->assertPathIs('/login');
});

it('allows an organizer to create an event with required information', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $eventDate = now()->format('n/j/Y');

    $page = visit('/dashboard/events/create')
        ->fill('name', 'Hamilton Summer Festival')
        ->click('#startDate')
        ->click("[data-day=\"{$eventDate}\"]");

    expect($page->value('input[name="startDate"]'))->not->toBe('');
    expect($page->value('input[name="endDate"]'))->not->toBe('');

    $page
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->click('#city')
        ->click('[role="option"]:has-text("Hamilton")')
        ->fill('location', 'Bayfront Park, Hamilton')
        ->click('button[type="submit"]')
        ->assertPathIs('/dashboard/events')
        ->assertSee('Event created successfully.');

});

it('shows validation errors when required event information is missing', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/dashboard/events/create')
        ->click('button[type="submit"]')
        ->assertPathIs('/dashboard/events/create')
        ->assertSee('The name field is required.')
        ->assertSee('The location field is required.')
        ->assertSee('The city field is required.')
        ->assertSee('The category field is required.')
        ->assertSee('The start date field is required.')
        ->assertPathIs('/dashboard/events/create');
});

it('shows images preview when they are attached', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/dashboard/events/create')
        ->attach('featuredImage', public_path('android-chrome-192x192.png'))
        ->attach('mapImage', public_path('android-chrome-512x512.png'))
        ->assertVisible('img[alt="Featured event image preview"]')
        ->assertVisible('img[alt="Event map image preview"]');
});

it('allows an organizer to create an event with two stands', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $eventDate = now()->format('n/j/Y');

    visit('/dashboard/events/create')
        ->fill('name', 'Hamilton Summer Festival')
        ->click('#startDate')
        ->click("[data-day=\"{$eventDate}\"]")
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->click('#city')
        ->click('[role="option"]:has-text("Hamilton")')
        ->fill('location', 'Bayfront Park, Hamilton')
        ->fill('#standLabel', 'A1')
        ->fill('#standSize', '10 x 10 ft')
        ->fill('#standDescription', 'Corner spot near the entrance')
        ->press('Add stand')
        ->fill('#standLabel', 'B2')
        ->fill('#standSize', '10 x 20 ft')
        ->fill('#standDescription', 'Large stand near the main stage')
        ->press('Add stand')
        ->assertSee('A1')
        ->assertSee('B2')
        ->click('button[type="submit"]')
        ->assertPathIs('/dashboard/events')
        ->assertSee('Event created successfully.');

});

it('shows validation errors when a stand label is missing', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/dashboard/events/create')
        ->fill('#standSize', '10 x 10 ft')
        ->fill('#standDescription', 'A stand without a label')
        ->assertDisabled('button:has-text("Add stand")')
        ->assertSee('No stands yet');
});

it('shows validation errors for invalid stand information', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $eventDate = now()->format('n/j/Y');

    visit('/dashboard/events/create')
        ->fill('name', 'Hamilton Summer Festival')
        ->click('#startDate')
        ->click("[data-day=\"{$eventDate}\"]")
        ->fill('location', 'Bayfront Park, Hamilton')
        ->fill('#standLabel', 'A1')
        ->fill('#standSize', str_repeat('S', 101))
        ->press('Add stand')
        ->click('button[type="submit"]')
        ->assertPathIs('/dashboard/events/create')
        ->assertSee('The stand size field must not be greater than 100 characters.');
});
