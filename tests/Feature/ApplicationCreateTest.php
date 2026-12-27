<?php

use App\Models\User;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->vendor = User::factory()->vendor()->create();
    $this->event = createCompleteEventTest($this->organizer);
    $this->stand = $this->event->stands()->first();
});

it('loads the application create page for vendors', function () {
    $this->actingAs($this->vendor);

    $this->get("/applications/create?stand_id={$this->stand->id}")
        ->assertStatus(200);
});

it('forbids access to the application create page for organizers', function () {
    $this->actingAs($this->organizer);

    $this->get("/applications/create?stand_id={$this->stand->id}")
        ->assertForbidden();
});

it('redirects guests to the login page when trying to access the application create page', function () {
    $this->get("/applications/create?stand_id={$this->stand->id}")
        ->assertRedirect('/login');
});

it('shows 404 if the stand does not exist', function () {
    $this->actingAs($this->vendor);

    $this->get('/applications/create?stand_id=999')
        ->assertNotFound();
});

it('shows 404 if the stand is not valid', function () {
    $this->actingAs($this->vendor);

    $this->get('/applications/create')
        ->assertNotFound();
});

it('redirects to the application show if the vendor has already applied for the stand', function () {
    $this->actingAs($this->vendor);

    $application = $this->vendor->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Test message',
        'status' => 'pending',
    ]);

    $this->get("/applications/create?stand_id={$this->stand->id}")
        ->assertRedirect("/applications/{$application->id}");
});

it('fails when the vendor submits an application with missing fields', function () {
    $this->actingAs($this->vendor);

    $response = $this->post('/applications', [
        'stand_id' => $this->stand->id,
        'message' => '',
    ]);

    $response->assertSessionHasErrors(['message']);
});

it('fails when the vendor submits an application with a message that is too long', function () {
    $this->actingAs($this->vendor);

    $response = $this->post('/applications', [
        'stand_id' => $this->stand->id,
        'message' => str_repeat('a', 1001),
    ]);

    $response->assertSessionHasErrors(['message']);
});

it('creates a new application when message is valid', function () {
    $this->actingAs($this->vendor);

    $response = $this->post('/applications', [
        'stand_id' => $this->stand->id,
        'message' => 'This is a valid message.',
    ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('applications', [
        'stand_id' => $this->stand->id,
        'user_id' => $this->vendor->id,
        'message' => 'This is a valid message.',
        'status' => 'pending',
    ]);
});

it('sends the vendor to the event page when the stand is already taken', function () {
    User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Approved first.',
        'status' => 'approved',
    ]);

    $this->actingAs($this->vendor)
        ->get("/applications/create?stand_id={$this->stand->id}")
        ->assertRedirect(route('events.show', $this->event));
});

it('does not create an application for a taken stand', function () {
    User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Approved first.',
        'status' => 'approved',
    ]);

    $this->actingAs($this->vendor)
        ->post('/applications', ['stand_id' => $this->stand->id, 'message' => 'Me too.'])
        ->assertRedirect(route('events.show', $this->event));

    $this->assertDatabaseMissing('applications', ['user_id' => $this->vendor->id]);
});
