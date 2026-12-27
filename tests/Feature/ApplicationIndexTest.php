<?php

use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->organizer()->create();

    $event = createCompleteEventTest($this->user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $this->application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => fake()->sentence(),
    ]);
});

it('loads the applications page for vendors', function () {
    $this->actingAs($this->application->user)->get(route('applications.index'))
        ->assertOk();
});

it('redirects organizers to the dashboard applications page', function () {
    $this->actingAs($this->user)->get(route('applications.index'))
        ->assertRedirect(route('dashboard.applications.index'));
});

it('redirects if the user is not logged in', function () {
    $this->get(route('applications.index'))
        ->assertRedirect(route('login'));
});
