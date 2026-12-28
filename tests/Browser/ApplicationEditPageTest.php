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

    visit("/applications/{$this->application->id}/edit")
        ->assertPathIs("/applications/{$this->application->id}/edit");
});

it('forbids access to the application edit page for organizers', function () {
    $this->actingAs($this->organizer);

    visit("/applications/{$this->application->id}/edit")
        ->assertSee('403')
        ->assertPathIs("/applications/{$this->application->id}/edit");
});

it('redirects guests to the login page when trying to access the application edit page', function () {
    visit("/applications/{$this->application->id}/edit")
        ->assertPathIs('/login');
});

it('forbids access if the application does not belong to the vendor', function () {
    $otherVendor = User::factory()->vendor()->create();
    $this->actingAs($otherVendor);

    visit("/applications/{$this->application->id}/edit")
        ->assertSee('403')
        ->assertPathIs("/applications/{$this->application->id}/edit");
});

it('forbids access if the application is not pending', function () {
    $this->application->update(['status' => 'approved']);

    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}/edit")
        ->assertSee('403')
        ->assertPathIs("/applications/{$this->application->id}/edit");
});

it('shows 404 if the application does not exist', function () {
    $this->actingAs($this->vendor);

    visit('/applications/999/edit')
        ->assertSee('404')
        ->assertPathIs('/applications/999/edit');
});

it('show validation errors when the message is missing', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}/edit")
        ->fill('message', '')
        ->press('@update-application-button')
        ->assertSee('The message field is required.');
});

it('show validation errors when the message is too long', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}/edit")
        ->fill('message', str_repeat('a', 1001))
        ->press('@update-application-button')
        ->assertSee('The message field must not be greater than 1000 characters');
});

it('updates the application message', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}/edit")
        ->fill('message', 'Updated message')
        ->press('@update-application-button')
        ->assertPathIs("/applications/{$this->application->id}")
        ->assertSee('Application updated successfully.')
        ->assertSee('Updated message');
});

it('deletes the application', function () {
    $this->actingAs($this->vendor);

    visit("/applications/{$this->application->id}")
        ->press('@delete-application-button')
        ->assertSee("Delete this application? This can't be undone.")
        ->press('@confirm-delete-application-button')
        ->assertPathIs('/applications')
        ->assertSee('Application deleted successfully.');
});
