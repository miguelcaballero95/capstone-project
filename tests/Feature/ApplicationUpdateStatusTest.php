<?php

use App\Models\User;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->vendor = User::factory()->vendor()->create();
    $this->event = createCompleteEventTest($this->organizer);
    $this->application = $this->vendor->applications()->create([
        'stand_id' => $this->event->stands()->first()->id,
        'message' => 'I would like to apply for this stand.',
    ]);
});

it('forbids a vendor to update the application status', function () {
    $this->actingAs($this->vendor);
    $response = $this->patch(route('applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertStatus(403);
});

it('redirects guests when trying to update the application status', function () {
    $response = $this->patch(route('applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertRedirect('/login');
});

it('fails when an organizer tries to update the application status of another organizer event', function () {
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    $response = $this->patch(route('applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertStatus(403);
});

it('fails when an organizer tries to update the application status of a non-existing application', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('applications.updateStatus', ['application' => 999]), [
        'status' => 'approved',
    ]);
    $response->assertStatus(404);
});

it('fails when an organizer tries to update the application status with an invalid status', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'invalid_status',
    ]);
    $response->assertSessionHasErrors(['status']);
});

it('fails when an organizer tries to update the application status with a missing status', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('applications.updateStatus', ['application' => $this->application->id]), []);
    $response->assertSessionHasErrors(['status']);
});

it('updates the application status when everything is valid', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('applications', [
        'id' => $this->application->id,
        'status' => 'approved',
    ]);
});
