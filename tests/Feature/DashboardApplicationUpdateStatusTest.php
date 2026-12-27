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
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertStatus(403);
});

it('redirects guests when trying to update the application status', function () {
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertRedirect('/login');
});

it('fails when an organizer tries to update the application status of another organizer event', function () {
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertStatus(403);
});

it('fails when an organizer tries to update the application status of a non-existing application', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => 999]), [
        'status' => 'approved',
    ]);
    $response->assertStatus(404);
});

it('fails when an organizer tries to update the application status with an invalid status', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'invalid_status',
    ]);
    $response->assertSessionHasErrors(['status']);
});

it('fails when an organizer tries to update the application status with a missing status', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => $this->application->id]), []);
    $response->assertSessionHasErrors(['status']);
});

it('updates the application status when everything is valid', function () {
    $this->actingAs($this->organizer);
    $response = $this->patch(route('dashboard.applications.updateStatus', ['application' => $this->application->id]), [
        'status' => 'approved',
    ]);
    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('applications', [
        'id' => $this->application->id,
        'status' => 'approved',
    ]);
});

it('rejects the other pending applications for that stand when one is approved', function () {
    [$stand, $otherStand] = $this->event->stands;
    $sameStand = User::factory()->vendor()->create()->applications()->create(['stand_id' => $stand->id, 'message' => 'Me too.']);
    $elsewhere = User::factory()->vendor()->create()->applications()->create(['stand_id' => $otherStand->id, 'message' => 'Other stand.']);

    $this->actingAs($this->organizer)
        ->patch(route('dashboard.applications.updateStatus', $this->application), ['status' => 'approved'])
        ->assertSessionHasNoErrors();

    expect($sameStand->refresh()->status)->toBe('rejected')
        ->and($elsewhere->refresh()->status)->toBe('pending');
});

it('leaves the other applications pending when one is rejected', function () {
    $other = User::factory()->vendor()->create()->applications()->create(['stand_id' => $this->application->stand_id, 'message' => 'Me too.']);

    $this->actingAs($this->organizer)
        ->patch(route('dashboard.applications.updateStatus', $this->application), ['status' => 'rejected'])
        ->assertSessionHasNoErrors();

    expect($other->refresh()->status)->toBe('pending');
});

it('refuses to approve a second vendor for a stand', function () {
    User::factory()->vendor()->create()->applications()->create(['stand_id' => $this->application->stand_id, 'message' => 'First.', 'status' => 'approved']);

    $this->actingAs($this->organizer)
        ->patch(route('dashboard.applications.updateStatus', $this->application), ['status' => 'approved'])
        ->assertSessionHasErrors(['status' => 'This stand already has an approved vendor.']);

    expect($this->application->refresh()->status)->toBe('pending');
});

it('forbids changing an application that was already decided', function () {
    $this->application->update(['status' => 'rejected']);

    $this->actingAs($this->organizer)
        ->patch(route('dashboard.applications.updateStatus', $this->application), ['status' => 'approved'])
        ->assertForbidden();
});
