<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows stands awaiting a decision first and taken stands last', function () {
    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();
    $event = createEventTest($organizer);
    [$open, $taken, $pending] = $event->stands()->createMany([
        ['label' => 'Open'],
        ['label' => 'Taken'],
        ['label' => 'Pending'],
    ]);
    $vendor->applications()->create(['stand_id' => $taken->id, 'message' => 'Hi', 'status' => 'approved']);
    $vendor->applications()->create(['stand_id' => $pending->id, 'message' => 'Hi', 'status' => 'pending']);

    $this->actingAs($organizer)
        ->get(route('dashboard.events.show', $event))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/events/show')
            ->where('event.stands.0.id', $pending->id)
            ->where('event.stands.0.pending_count', 1)
            ->where('event.stands.1.id', $open->id)
            ->where('event.stands.2.id', $taken->id)
            ->where('event.stands.2.is_taken', true));
});

it('forbids an organizer from viewing another organizer event', function () {
    $event = createEventTest(User::factory()->organizer()->create());

    $this->actingAs(User::factory()->organizer()->create())
        ->get(route('dashboard.events.show', $event))
        ->assertForbidden();
});

it('forbids a vendor from viewing the dashboard event page', function () {
    $event = createEventTest(User::factory()->organizer()->create());

    $this->actingAs(User::factory()->vendor()->create())
        ->get(route('dashboard.events.show', $event))
        ->assertForbidden();
});

it('redirects an organizer from the public event page to the dashboard', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);

    $this->actingAs($organizer)
        ->get(route('events.show', $event))
        ->assertRedirect(route('dashboard.events.show', $event));
});
