<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;

it('loads the event organizer index page', function () {

    $user = User::factory()->organizer()->create();

    $this->actingAs($user);

    visit('/events')
        ->assertSee('New Event')
        ->assertPathIs('/events');
});

it('loads the event index page for vendors', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Upcoming Events');
});

it('redirects if the user is not logged in', function () {
    visit('/events')
        ->assertPathIs('/login');
});

it("must show only organizer user's events for organizers", function () {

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

it('shows all events created by many organizers for vendors', function () {
    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();
    $event1 = createEventTest($organizer1);
    $event2 = createEventTest($organizer2);
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->assertSee($event1->name)
        ->assertSee($event2->name);
});

it('does not show past events for organizers', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createEventTest($user, true);

    visit('/events')
        ->assertDontSee($event->name)
        ->assertPathIs('/events');

});

it('does not show past events for vendors', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs(User::factory()->vendor()->create());

    $event = createEventTest($user, true);

    visit('/events')
        ->assertDontSee($event->name)
        ->assertPathIs('/events');

});

it('shows past events link if there are past events for organizers', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);
    createEventTest($user, true);

    visit('/events')
        ->assertSee('View past events')
        ->assertPathIs('/events');
});

it('does not show past events link if there are past events for vendors', function () {

    $user = User::factory()->organizer()->create();
    createEventTest($user);
    $pastEvent = createEventTest($user, true);

    $this->actingAs(User::factory()->vendor()->create());

    visit('/events')
        ->assertDontSee('View past events')
        ->assertDontSee($pastEvent->name)
        ->assertPathIs('/events');
});

it('redirects to past events page when clicking past events link for organizers', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);
    createEventTest($user, true);

    visit('/events')
        ->click('View past events')
        ->assertPathIs('/events/past');
});

it('does not show past events link if there are no past events for organizers', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    createEventTest($user);

    visit('/events')
        ->assertDontSee('View past events')
        ->assertPathIs('/events');
});

it('shows a message when no events are found for organizers', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/events')
        ->assertSee('Create your first event')
        ->assertPathIs('/events');
});

it('shows a message when no events are found for vendors', function () {
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->assertSee('No events yet');
});

it('shows events table with an event incomplete for organizers', function () {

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

it('shows events table with an event complete for organizers', function () {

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

it('does not show new event button for vendors', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/events')
        ->assertDontSee('New event')
        ->assertPathIs('/events');
});

it('redirects to edit event page when clicking edit event', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user);
    $this->actingAs($user);

    visit('/events')
        ->click('Edit')
        ->assertPathIs("/events/{$event->id}/edit");
});

it('does not show edit event button for vendors', function () {

    $user = User::factory()->organizer()->create();
    $event = createEventTest($user);
    $this->actingAs(User::factory()->vendor()->create());

    visit('/events')
        ->assertDontSee('Edit')
        ->assertPathIs('/events');
});

it('redirects to view event page when clicking view event for organizers', function () {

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

it('shows the filters form for vendors', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Category')
        ->assertSee('Location')
        ->assertSee('Filter');
});

it('does not show the filters form for organizers', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertDontSee('Category')
        ->assertDontSee('Location')
        ->assertDontSee('Filter');
});

it('shows the search form for vendors', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Search');
});

it('does not show the search form for organizers', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertDontSee('Search');
});

it('must filter events by category', function () {
    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();

    $event1 = Event::factory()->create([
        'user_id' => $organizer1->id,
        'category' => EventCategory::ARTS_CRAFTS->value,
    ]);
    $event2 = Event::factory()->create([
        'user_id' => $organizer2->id,
        'category' => EventCategory::OTHER->value,
    ]);

    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->click('Filter')
        ->assertPathIs('/events')
        ->assertSee($event1->name)
        ->assertDontSee($event2->name);
});

it('must filter events by city', function () {
    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();

    $event1 = Event::factory()->create([
        'user_id' => $organizer1->id,
        'city' => OntarioCity::TORONTO->value,
    ]);
    $event2 = Event::factory()->create([
        'user_id' => $organizer2->id,
        'city' => OntarioCity::HAMILTON->value,
    ]);

    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->click('#city')
        ->click('[role="option"]:has-text("Hamilton")')
        ->click('Filter')
        ->assertPathIs('/events')
        ->assertSee($event2->name)
        ->assertDontSee($event1->name);
});

it('must filter events by category and city', function () {
    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();

    $event1 = Event::factory()->create([
        'user_id' => $organizer1->id,
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::TORONTO->value,
    ]);
    $event2 = Event::factory()->create([
        'user_id' => $organizer2->id,
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
    ]);

    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->click('#city')
        ->click('[role="option"]:has-text("Hamilton")')
        ->click('Filter')
        ->assertPathIs('/events')
        ->assertSee($event2->name)
        ->assertDontSee($event1->name);
});

it('must filter events by search', function () {
    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();

    $event1 = createEventTest($organizer1);
    $event2 = createEventTest($organizer2);

    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->fill('search', $event1->name)
        ->click('Search')
        ->assertSee($event1->name)
        ->assertDontSee($event2->name);
});
