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

it('loads the application show page for vendors', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertPathIs("/applications/{$this->application->id}");
});

it('redirects to login page if not logged in', function () {
    visit('/applications/1')
        ->assertPathIs('/login');
});

it('shows 404 page if application does not exist', function () {

    $this->actingAs($this->vendor);

    visit('/applications/999')
        ->assertSee('404')
        ->assertPathIs('/applications/999');
});

it('forbids access if a vendor tries to load another application', function () {
    $otherVendor = User::factory()->vendor()->create();
    $this->actingAs($otherVendor);

    visit("/applications/{$this->application->id}")
        ->assertSee('403')
        ->assertPathIs("/applications/{$this->application->id}");
});

it('shows event details for vendors', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertSee('Event details')
        ->assertSee($this->event->name);
});

it('shows stand details for vendors', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertSee($this->application->stand->label);
});

it('shows message of interest for vendors', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertSee('Message of interest')
        ->assertSee($this->application->message);
});

it('shows organizer information for vendors', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertSee($this->organizer->email);
});

it('shows edit and delete buttons for vendors', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertSee('Edit application')
        ->assertSee('Delete application');
});

it('does not show edit or delete buttons for vendors if the application is not pending', function () {
    $this->application->update(['status' => 'approved']);
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->assertDontSee('Edit application')
        ->assertDontSee('Delete application');
});
