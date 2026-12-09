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

it('forbids an organizer to delete an application', function () {
    $this->actingAs($this->organizer);

    $this->delete(route('applications.destroy', ['application' => $this->application->id]))
        ->assertStatus(403);
});

it('redirects guests to the login page when trying to delete an application', function () {
    $this->delete(route('applications.destroy', ['application' => $this->application->id]))
        ->assertRedirect(route('login'));
});

it('forbids a vendor to delete another vendor application', function () {
    $otherVendor = User::factory()->vendor()->create();
    $this->actingAs($otherVendor);

    $this->delete(route('applications.destroy', ['application' => $this->application->id]))
        ->assertStatus(403);
});

it('forbids a vendor to delete an application that is not pending', function () {
    $this->application->update(['status' => 'approved']);

    $this->actingAs($this->vendor);

    $this->delete(route('applications.destroy', ['application' => $this->application->id]))
        ->assertStatus(403);
});

it('returns 404 if the application does not exist', function () {
    $this->actingAs($this->vendor);

    $this->delete(route('applications.destroy', ['application' => 999]))
        ->assertStatus(404);
});

it('allows a vendor to delete their own pending application', function () {
    $this->actingAs($this->vendor);

    $this->delete(route('applications.destroy', ['application' => $this->application->id]))
        ->assertStatus(302);
    $this->assertDatabaseMissing('applications', ['id' => $this->application->id]);
});
