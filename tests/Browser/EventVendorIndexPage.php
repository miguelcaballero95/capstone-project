<?php

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;

it('loads the event index page', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Upcoming Events');
});

it('shows the filters form', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Category')
        ->assertSee('Location')
        ->assertSee('Filter');
});

it('shows the search form', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    visit('/events')
        ->assertSee('Search');
});

it('shows all events created by many organizers', function () {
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

it('shows a message when no events are found', function () {
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->assertSee('No events yet');
});

it('shows event details', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);

    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    $category = EventCategory::tryFrom($event->category)?->label() ?? $event->category;
    $city = OntarioCity::tryFrom($event->city)?->label() ?? $event->city;

    visit('/events')
        ->assertSee($event->name)
        ->assertSee(date('M j, Y', strtotime($event->start_date)))
        ->assertSee($category)
        ->assertSee($city);
});

it('redirects to event details page when clicking on an event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);

    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);

    visit('/events')
        ->click($event->name)
        ->assertPathIs("/events/{$event->id}");
});
