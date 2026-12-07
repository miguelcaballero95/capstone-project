<?php

use App\Models\User;
use App\OntarioCity;

it('loads the event organizer index page', function () {

    $user = User::factory()->organizer()->create();

    $this->actingAs($user);

    visit('/events')
        ->assertSee('New Event')
        ->assertPathIs('/events');
});

it('cannot see the event organizer index page if not logged in', function () {
    visit('/events')
        ->assertPathIs('/login');
});

it('must see their own events no other events', function () {

    $user1 = User::factory()->organizer()->create();
    $event1 = createEventTest($user1);

    $user2 = User::factory()->organizer()->create();
    $event2 = createEventTest($user2);

    $this->actingAs($user1);

    visit('/events')
        ->assertSee($event1->name)
        ->assertDontSee($event2->name)
        ->assertPathIs('/events');

});

it('does not show past events', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createEventTest($user, true);

    visit('/events')
        ->assertDontSee($event->name)
        ->assertPathIs('/events');

});

it('shows past events link if there are past events', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);
    createEventTest($user, true);

    visit('/events')
        ->assertSee('View past events')
        ->assertPathIs('/events');
});

it('redirects to past events page when clicking past events link', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);
    createEventTest($user, true);

    visit('/events')
        ->click('View past events')
        ->assertPathIs('/events/past');
});

it('does not show past events link if there are no past events', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);

    visit('/events')
        ->assertDontSee('View past events')
        ->assertPathIs('/events');
});

it('shows empty message when no events', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/events')
        ->assertSee('Create your first event')
        ->assertPathIs('/events');
});

it('shows events table with an event incomplete', function () {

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
        ->assertSee('Edit')
        ->assertSee('View')
        ->assertSee('Details missing')
        ->assertPathIs('/events');
});

it('shows events table with an event complete', function () {

    $user = User::factory()->organizer()->create();
    $event = createCompleteEventTest($user);
    $this->actingAs($user);

    $city = OntarioCity::tryFrom($event->city)?->label() ?? $event->city;

    $startDate = date('M j, Y', strtotime($event->start_date));
    $endDate = date('M j, Y', strtotime($event->end_date));

    visit('/events')
        ->assertSee($event->name)
        ->assertSee($city)
        ->assertSee($startDate)
        ->assertSee($endDate)
        ->assertSee('Edit')
        ->assertSee('View')
        ->assertSee('All details added')
        ->assertPathIs('/events');
});

it('redirects to create event page when clicking new event', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/events')
        ->click('New event')
        ->assertPathIs('/events/create');
});

it('redirects to edit event page when clicking edit event', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user);
    $this->actingAs($user);

    visit('/events')
        ->click('Edit')
        ->assertPathIs("/events/{$event->id}/edit");
});

it('redirects to view event page when clicking view event', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user);
    $this->actingAs($user);

    visit('/events')
        ->click('View')
        ->assertPathIs("/events/{$event->id}");
});

it('redirects to view event page when clicking name of event', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user);
    $this->actingAs($user);

    visit('/events')
        ->click($event->name)
        ->assertPathIs("/events/{$event->id}");
});
