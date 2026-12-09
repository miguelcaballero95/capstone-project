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

    visit("/applications/create?stand_id={$this->stand->id}")
        ->assertPathIs('/applications/create');
});

it('forbids access to the application create page for organizers', function () {
    $this->actingAs($this->organizer);

    visit("/applications/create?stand_id={$this->stand->id}")
        ->assertSee('403')
        ->assertPathIs('/applications/create');
});

it('redirects guests to the login page when trying to access the application create page', function () {
    visit("/applications/create?stand_id={$this->stand->id}")
        ->assertPathIs('/login');
});

it('shows 404 if the stand does not exist', function () {
    $this->actingAs($this->vendor);

    visit('/applications/create?stand_id=999')
        ->assertSee('404')
        ->assertPathIs('/applications/create');
});

it('shows 404 if the stand is not valid', function () {
    $this->actingAs($this->vendor);

    visit('/applications/create')
        ->assertSee('404')
        ->assertPathIs('/applications/create');
});

it('redirects to the application show if the vendor has already applied for the stand', function () {
    $this->actingAs($this->vendor);

    $application = $this->vendor->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Test message',
        'status' => 'pending',
    ]);

    visit("/applications/create?stand_id={$this->stand->id}")
        ->assertPathIs("/applications/{$application->id}");
});

it('shows form to submit application', function () {
    $this->actingAs($this->vendor);
    visit("/applications/create?stand_id={$this->stand->id}")
        ->assertSee('Send application')
        ->assertPathIs('/applications/create');
});

it('show error validation error when submitting application with empty message', function () {
    $this->actingAs($this->vendor);
    visit("/applications/create?stand_id={$this->stand->id}")
        ->fill('message', '')
        ->press('@submit-application-button')
        ->assertSee('The message field is required.')
        ->assertPathIs('/applications/create');
});

it('shows error validation error when the message is more than 1000 characters', function () {
    $this->actingAs($this->vendor);
    visit("/applications/create?stand_id={$this->stand->id}")
        ->fill('message', str_repeat('a', 1001))
        ->press('@submit-application-button')
        ->assertSee('The message field must not be greater than 1000 characters')
        ->assertPathIs('/applications/create');
});

it('submits application successfully', function () {
    $this->actingAs($this->vendor);
    visit("/applications/create?stand_id={$this->stand->id}")
        ->fill('message', 'Test message')
        ->press('@submit-application-button')
        ->assertPathIs('/applications')
        ->assertSee('Application submitted successfully.');
});
