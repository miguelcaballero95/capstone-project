<?php

use App\Models\Event;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('redirects guests to the login page', function () {
    $this->get(route('dashboard.events.index'))
        ->assertRedirect(route('login'));
});

it('forbids vendors', function () {
    $this->actingAs(User::factory()->vendor()->create())
        ->get(route('dashboard.events.index'))
        ->assertForbidden();
});

it("lists only the organizer's upcoming events by start date", function () {
    $organizer = User::factory()->organizer()->create();

    $later = Event::factory()->for($organizer)->create([
        'start_date' => today()->addDays(10),
        'end_date' => today()->addDays(11),
    ]);
    $endsToday = Event::factory()->for($organizer)->create([
        'start_date' => today()->subDay(),
        'end_date' => today(),
    ]);
    Event::factory()->for($organizer)->past()->create();
    Event::factory()->for(User::factory()->organizer())->create();

    $this->actingAs($organizer)
        ->get(route('dashboard.events.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/events/index')
            ->where('period', 'upcoming')
            ->where('hasPastEvents', true)
            ->has('events.data', 2)
            ->where('events.data.0.id', $endsToday->id)
            ->where('events.data.1.id', $later->id));
});

it('lists only past events when the past period is requested', function () {
    $organizer = User::factory()->organizer()->create();

    $past = Event::factory()->for($organizer)->past()->create();
    Event::factory()->for($organizer)->create();

    $this->actingAs($organizer)
        ->get(route('dashboard.events.index', ['period' => 'past']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('period', 'past')
            ->has('events.data', 1)
            ->where('events.data.0.id', $past->id));
});

it('reports when there are no past events', function () {
    $organizer = User::factory()->organizer()->create();
    Event::factory()->for($organizer)->create();

    $this->actingAs($organizer)
        ->get(route('dashboard.events.index'))
        ->assertInertia(fn (Assert $page) => $page->where('hasPastEvents', false));
});

it('paginates ten events per page and keeps the period in page links', function () {
    $organizer = User::factory()->organizer()->create();
    Event::factory()->for($organizer)->past()->count(11)->create();

    $this->actingAs($organizer)
        ->get(route('dashboard.events.index', ['period' => 'past']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events.data', 10)
            ->where('events.total', 11)
            ->where('events.next_page_url', fn (string $url) => str_contains($url, 'period=past')));

    $this->get(route('dashboard.events.index', ['period' => 'past', 'page' => 2]))
        ->assertInertia(fn (Assert $page) => $page->has('events.data', 1));
});

it('sends only what the table shows', function () {
    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();

    $complete = createCompleteEventTest($organizer);
    $complete->update(['start_date' => today()->addDay(), 'end_date' => today()->addDays(2)]);
    $vendor->applications()->create([
        'stand_id' => $complete->stands->first()->id,
        'message' => 'Approved application',
        'status' => 'approved',
    ]);

    $incomplete = createEventTest($organizer);
    $incomplete->update(['start_date' => today()->addDays(10), 'end_date' => today()->addDays(11)]);

    $this->actingAs($organizer)
        ->get(route('dashboard.events.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('events.data.0', fn ($row) => collect($row)->keys()->sort()->values()->all() === [
                'category', 'city', 'dates', 'id', 'is_complete', 'name', 'stands_count', 'taken_stands_count',
            ])
            ->where('events.data.0.stands_count', 2)
            ->where('events.data.0.taken_stands_count', 1)
            ->where('events.data.0.is_complete', true)
            ->where('events.data.1.is_complete', false));
});
