<?php

use App\Models\User;

it('loads the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->assertSee('Delete event');
});

it('forbids a vendor to load the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);
    visit((route('events.delete', ['event' => $event->id])))
        ->assertSee('403');
});

it('redirects guests when trying to load the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->assertPathIs('/login');
});

it('forbids an organizer to load delete page of another organizer event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->assertSee('403');
});

it('shows warning message', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->assertSee('This action is irreversible.');
});

it('shows stands count', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->assertSee("{$event->stands()->count()} stands");
});

it('shows applications count', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    $applicationsCount = $event->stands->sum(fn ($stand) => $stand->applications->count());
    visit((route('events.delete', ['event' => $event->id])))
        ->assertSee("{$applicationsCount} applications");
});

it('redirects to event edit when clicking cancel', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->click('@cancel-event-button')
        ->assertPathIs("/dashboard/events/{$event->id}/edit");
});

it('deletes the event when clicking delete', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('events.delete', ['event' => $event->id])))
        ->click('@delete-event-button')
        ->assertPathIs('/events')
        ->assertSee('Event deleted successfully')
        ->assertDontSee($event->name);
});
