<?php

use App\Models\User;

it('loads the event delete page for organizer', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->actingAs($organizer);
    $this->get(route('events.delete', ['event' => $event->id]))
        ->assertStatus(200);
});

it('forbids a vendor to load the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);
    $this->get(route('events.delete', ['event' => $event->id]))
        ->assertForbidden();
});

it('redirects a guest to login when trying to load the event delete page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->get(route('events.delete', ['event' => $event->id]))
        ->assertRedirect('/login');
});

it('forbids an organizer to load delete page of another organizer event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    $this->get(route('events.delete', ['event' => $event->id]))
        ->assertForbidden();
});

it('forbids a vendor to delete an event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $vendor = User::factory()->vendor()->create();
    $this->actingAs($vendor);
    $this->delete(route('events.destroy', ['event' => $event->id]))
        ->assertForbidden();
});

it('forbids an organizer to delete another organizer event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    $this->delete(route('events.destroy', ['event' => $event->id]))
        ->assertForbidden();
});

it('redirects a guest when trying to delete an event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->delete(route('events.destroy', ['event' => $event->id]))
        ->assertRedirect('/login');
});

it('deletes an event for the organizer', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createEventTest($organizer);
    $this->actingAs($organizer);
    $this->delete(route('events.destroy', ['event' => $event->id]))
        ->assertRedirect(route('events.index'));

    $this->assertDatabaseMissing('events', [
        'id' => $event->id,
    ]);
});

it('deletes an event with stands', function () {

    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    $this->delete(route('events.destroy', ['event' => $event->id]))
        ->assertRedirect(route('events.index'));

    $this->assertDatabaseMissing('events', [
        'id' => $event->id,
    ]);

    $this->assertDatabaseMissing('stands', [
        'event_id' => $event->id,
    ]);
});

it('deletes an event with applications to stands', function () {

    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);
    $this->actingAs($organizer);
    $this->delete(route('events.destroy', ['event' => $event->id]))
        ->assertRedirect(route('events.index'));

    $this->assertDatabaseMissing('events', [
        'id' => $event->id,
    ]);

    $this->assertDatabaseMissing('stands', [
        'event_id' => $event->id,
    ]);

    $this->assertDatabaseMissing('applications', [
        'id' => $application->id,
    ]);

    foreach ($event->stands as $stand) {
        $this->assertDatabaseMissing('applications', [
            'stand_id' => $stand->id,
        ]);
    }
});
