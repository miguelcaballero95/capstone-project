<?php

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;

it('loads the event index page for organizers', function () {
    $this->actingAs(User::factory()->organizer()->create());

    visit('/events')
        ->assertSee('Upcoming events')
        ->assertSee('Dashboard')
        ->assertPathIs('/events')
        ->assertNoJavaScriptErrors();
});

it('loads the event index page for vendors', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Upcoming events');
});

it('loads the event index page for guests', function () {
    visit('/events')
        ->assertSee('Upcoming events')
        ->assertSee('Log in')
        ->assertDontSee('Applications')
        ->assertPathIs('/events')
        ->assertNoJavaScriptErrors();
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

it('does not show past events for vendors', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs(User::factory()->vendor()->create());

    $event = createEventTest($user, true);

    visit('/events')
        ->assertDontSee($event->name)
        ->assertPathIs('/events');

});

it('does not show past events link if there are past events for vendors', function () {

    $user = User::factory()->organizer()->create();
    createEventTest($user);
    $pastEvent = createEventTest($user, true);

    $this->actingAs(User::factory()->vendor()->create());

    visit('/events')
        ->assertDontSee('Past events')
        ->assertDontSee($pastEvent->name)
        ->assertPathIs('/events');
});

it('shows a message when no events are found for vendors', function () {
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->assertSee('There are no upcoming events right now.');
});

it('does not show new event button for vendors', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/events')
        ->assertDontSee('Create event')
        ->assertPathIs('/events');
});

it('shows the filters form for vendors', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Category')
        ->assertSee('City')
        ->assertSee('All categories');
});

it('shows the search form for vendors', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Search');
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
        ->click('@events-search-button')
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
        ->click('@events-search-button')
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
        ->click('@events-search-button')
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
        ->click('@events-search-button')
        ->assertSee($event1->name)
        ->assertDontSee($event2->name);
});

it('pages through the events', function () {
    Event::factory()->count(10)->create();

    visit('/events')
        ->assertSee('1-9 of 10 events')
        ->click('Next')
        ->assertSee('10-10 of 10 events')
        ->assertNoJavaScriptErrors();
});

it('removes a filter by choosing all categories', function () {
    $event = Event::factory()->create(['category' => EventCategory::ARTS_CRAFTS->value]);

    visit('/events?category='.EventCategory::OTHER->value)
        ->assertSee('No upcoming events match these filters.')
        ->click('#category')
        ->click('[role="option"]:has-text("All categories")')
        ->click('@events-search-button')
        ->assertSee($event->name);
});
