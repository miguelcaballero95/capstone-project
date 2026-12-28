<?php

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the events page for organizers', function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->get(route('events.index'))
        ->assertOk();
});

it('loads the event vendor index page', function () {
    $user = User::factory()->vendor()->create();

    $this->actingAs($user);

    $this->get(route('events.index'))
        ->assertStatus(200);
});

it('loads the events page for guests', function () {
    $this->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('events/index'));
});

it('shows 9 events per page', function () {
    Event::factory()->count(10)->create();

    $this->get(route('events.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events.data', 9)
            ->where('events.total', 10));

    $this->get(route('events.index', ['page' => 2]))
        ->assertInertia(fn (Assert $page) => $page->has('events.data', 1));
});

it('keeps the filters in the pagination links', function () {
    Event::factory()->count(10)->create(['category' => EventCategory::OTHER->value]);

    $this->get(route('events.index', ['category' => EventCategory::OTHER->value]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('events.next_page_url', fn (string $url) => str_contains($url, 'category=other')));
});

it('combines the search with the category filter', function () {
    $match = Event::factory()->create(['name' => 'Harvest Fair', 'category' => EventCategory::OTHER->value]);
    Event::factory()->create(['name' => 'Harvest Market', 'category' => EventCategory::ARTS_CRAFTS->value]);
    Event::factory()->create(['name' => 'Winter Show', 'category' => EventCategory::OTHER->value]);

    $this->get(route('events.index', ['search' => 'Harvest', 'category' => EventCategory::OTHER->value]))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events.data', 1)
            ->where('events.data.0.id', $match->id));
});

it('lists an event on its last day and hides it afterwards', function () {
    $endsToday = Event::factory()->create(['start_date' => today(), 'end_date' => today()]);
    Event::factory()->create(['start_date' => today()->subDay(), 'end_date' => today()->subDay()]);

    $this->get(route('events.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events.data', 1)
            ->where('events.data.0.id', $endsToday->id));
});
