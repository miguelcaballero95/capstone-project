<?php

use App\Models\User;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->actingAs($this->organizer);
});

it('opens an event and a waiting application from the dashboard', function () {
    $event = createCompleteEventTest($this->organizer);
    $application = User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $event->stands()->first()->id,
        'message' => 'Hi',
        'status' => 'pending',
    ]);

    visit('/dashboard')
        ->assertSee('1 application is waiting for your decision.')
        ->assertSee('0 of 2 taken, 1 with applications')
        ->assertNoJavaScriptErrors()
        ->click('@overview-event-link')
        ->assertPathIs("/dashboard/events/{$event->id}");

    visit('/dashboard')
        ->click('@waiting-link')
        ->assertPathIs("/dashboard/applications/{$application->id}");
});

it('shows the empty state to a new organizer', function () {
    visit('/dashboard')
        ->assertSee("You haven't listed an event yet.")
        ->assertNoJavaScriptErrors();
});
