<?php

use App\Models\User;
use App\OntarioCity;

it('loads the past events page', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    createEventTest($user, true);

    visit('/events/past')
        ->assertSee('My past events')
        ->assertPathIs('/events/past');
});

it('cannot see the event organizer index page if not logged in', function () {
    visit('/events')
        ->assertPathIs('/login');
});

it('forbids access when user is vendor', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/events/past')
        ->assertSee('403')
        ->assertPathIs('/events/past');
});

it('must see their own past events no other events', function () {

    $user1 = User::factory()->organizer()->create();
    $event1 = createEventTest($user1, true);

    $user2 = User::factory()->organizer()->create();
    $event2 = createEventTest($user2, true);

    $this->actingAs($user1);

    visit('/events/past')
        ->assertSee($event1->name)
        ->assertDontSee($event2->name)
        ->assertPathIs('/events/past');

});

it('does not show upcoming events', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createEventTest($user);

    visit('/events/past')
        ->assertDontSee($event->name)
        ->assertPathIs('/events/past');

});

it('shows upcoming events link', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);

    visit('/events/past')
        ->assertSee('View upcoming events')
        ->assertPathIs('/events/past');
});

it('redirects to events page when clicking upcoming events link', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);

    visit('/events/past')
        ->click('View upcoming events')
        ->assertPathIs('/events');
});

it('shows empty message when no events', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/events/past')
        ->assertSee('Create your first event')
        ->assertPathIs('/events/past');
});

it('shows events table with event details', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user);
    $this->actingAs($user);

    $city = OntarioCity::tryFrom($event->city)?->label() ?? $event->city;

    $startDate = date('M j, Y', strtotime($event->start_date));
    $endDate = date('M j, Y', strtotime($event->end_date));

    visit('/events')
        ->assertSee($event->name)
        ->assertSee($city)
        ->assertSee($startDate)
        ->assertSee($endDate)
        ->assertDontSee('Edit')
        ->assertSee('View')
        ->assertDontSee('Details missing')
        ->assertPathIs('/events/past');
});

it('redirects to view event page when clicking view event', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user, true);
    $this->actingAs($user);

    visit('/events/past')
        ->click('View')
        ->assertPathIs("/events/{$event->id}");
});

it('redirects to view event page when clicking name of event', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user, true);
    $this->actingAs($user);

    visit('/events/past')
        ->click($event->name)
        ->assertPathIs("/events/{$event->id}");
});
