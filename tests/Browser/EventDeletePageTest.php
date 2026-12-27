<?php

use App\Models\User;

it('loads the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertSee('Delete event');
});

it('forbids a vendor to load the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertSee('403');
});

it('redirects guests when trying to load the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertPathIs('/login');
});

it('forbids an organizer to load delete page of another organizer event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertSee('403');
});

it('shows warning message', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertSee('This can\'t be undone.');
});

it('shows stands count', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertSee("{$event->stands()->count()} stands");
});

it('shows applications count', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    $applicationsCount = $event->stands->sum(fn ($stand) => $stand->applications->count());
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->assertSee("{$applicationsCount} applications");
});

it('redirects to event edit when clicking cancel', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->click('@cancel-event-button')
        ->assertPathIs("/dashboard/events/{$event->id}/edit");
});

it('deletes the event when clicking delete', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    visit((route('dashboard.events.delete', ['event' => $event->id])))
        ->click('@delete-event-button')
        ->assertPathIs('/dashboard/events')
        ->assertSee('Event deleted successfully')
        ->assertDontSee($event->name);
});

it('requires the event name before deleting an event with approved vendors', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $vendor = User::factory()->vendor()->create();
    $vendor->applications()->create([
        'stand_id' => $event->stands()->firstOrFail()->id,
        'message' => 'I would like to apply for this stand.',
        'status' => 'approved',
    ]);
    $this->actingAs($organizer);

    visit(route('dashboard.events.delete', ['event' => $event->id]))
        ->assertSee('1 approved vendor will lose their stand.')
        ->assertSee($vendor->email)
        ->assertButtonDisabled('@delete-event-button')
        ->fill('@confirm-event-name', $event->name)
        ->assertButtonEnabled('@delete-event-button')
        ->click('@delete-event-button')
        ->assertPathIs('/dashboard/events')
        ->assertNoJavaScriptErrors();
});

it('offers delete on the page of a past event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer, past: true);
    $this->actingAs($organizer);

    visit(route('dashboard.events.show', ['event' => $event->id]))
        ->click('@event-delete-button')
        ->assertPathIs("/dashboard/events/{$event->id}/delete")
        ->assertNoJavaScriptErrors();
});
