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

it('loads the application edit page for vendors', function () {
    $this->actingAs($this->vendor);

    $this->get(route('applications.edit', ['application' => $this->application->id]))
        ->assertStatus(200);
});

it('forbids access to the application edit page for organizers', function () {
    $this->actingAs($this->organizer);

    $this->get(route('applications.edit', ['application' => $this->application->id]))
        ->assertStatus(403);
});

it('redirects guests to the login page when trying to access the application edit page', function () {
    $this->get(route('applications.edit', ['application' => $this->application->id]))
        ->assertRedirect(route('login'));
});

it('forbids access if the application does not belong to the vendor', function () {
    $otherVendor = User::factory()->vendor()->create();
    $this->actingAs($otherVendor);

    $this->get(route('applications.edit', ['application' => $this->application->id]))
        ->assertStatus(403);
});

it('returns 404 if the application does not exist', function () {
    $this->actingAs($this->vendor);

    $this->get(route('applications.edit', ['application' => 999]))
        ->assertStatus(404);
});

it('forbids access if the application is not pending', function () {
    $this->application->update(['status' => 'approved']);

    $this->actingAs($this->vendor);

    $this->get(route('applications.edit', ['application' => $this->application->id]))
        ->assertStatus(403);
});

it('fails when the message is missing', function () {
    $this->actingAs($this->vendor);

    $response = $this->patch(route('applications.update', ['application' => $this->application->id]), [
        'message' => '',
    ]);

    $response->assertSessionHasErrors('message');
});

it('fails when the message is too long', function () {
    $this->actingAs($this->vendor);

    $response = $this->patch(route('applications.update', ['application' => $this->application->id]), [
        'message' => str_repeat('a', 1001),
    ]);

    $response->assertSessionHasErrors('message');
});

it('updates the application message', function () {
    $this->actingAs($this->vendor);

    $newMessage = 'Updated application message.';
    $response = $this->patch(route('applications.update', ['application' => $this->application->id]), [
        'message' => $newMessage,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('applications.show', ['application' => $this->application->id]));

    $this->assertDatabaseHas('applications', [
        'id' => $this->application->id,
        'message' => $newMessage,
    ]);
});
