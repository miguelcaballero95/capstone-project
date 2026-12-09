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

it('loads the applications page', function () {
    $this->actingAs($this->user);
    visit('/applications')
        ->assertSee('Applications')
        ->assertPathIs('/applications');
});

it('redirects to login if not logged in', function () {
    visit('/applications')
        ->assertPathIs('/login');
});

it('shows empty message if no applications for organizer users', function () {

    $this->actingAs(User::factory()->organizer()->create());

    visit('/applications')
        ->assertSee('Applications not found, come back later or select a different filter')
        ->assertPathIs('/applications')
        ->click('@browse-events-button')
        ->assertPathIs('/events');
});

it('shows applications table for organizer users', function () {

    $this->actingAs($this->user);

    visit('/applications')
        ->assertSee($this->application->stand->event->name)
        ->assertSee($this->application->stand->label)
        ->assertSee('Pending')
        ->assertSee(date('M j, Y', strtotime($this->application->created_at)))
        ->assertPathIs('/applications');
});

it('redirects to application details when clicking event name', function () {
    $this->actingAs($this->user);
    visit('/applications')
        ->assertSee($this->application->stand->event->name)
        ->click($this->application->stand->event->name)
        ->assertPathIs("/applications/{$this->application->id}");
});

it('redirects to application details when clicking view button', function () {
    $this->actingAs($this->user);
    visit('/applications')
        ->assertSee('View')
        ->click('View')
        ->assertPathIs("/applications/{$this->application->id}");
});

it('shows rejected label for rejected applications', function () {
    $this->actingAs($this->user);
    $this->application->update(['status' => 'rejected']);
    visit('/applications')
        ->assertSee('Rejected')
        ->assertPathIs('/applications');
});

it('shows approved label for approved applications', function () {
    $this->actingAs($this->user);
    $this->application->update(['status' => 'approved']);
    visit('/applications')
        ->assertSee('Approved')
        ->assertPathIs('/applications');
});

it('does not show applications for other organizer events', function () {
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    visit('/applications')
        ->assertDontSee($this->application->stand->event->name)
        ->assertDontSee($this->application->stand->label)
        ->assertPathIs('/applications');
});

it('filters applications by approved status', function () {
    $this->actingAs($this->user);
    createEventTest($this->user);
    $this->application->update(['status' => 'approved']);
    visit('/applications')
        ->click('#status')
        ->click('[role="option"]:has-text("Approved")')
        ->assertSee('Approved')
        ->assertDontSee('Pending')
        ->assertDontSee('Rejected')
        ->assertPathIs('/applications');
});

it('filters applications by rejected status', function () {
    $this->actingAs($this->user);
    createEventTest($this->user);
    $this->application->update(['status' => 'rejected']);
    visit('/applications')
        ->click('#status')
        ->click('[role="option"]:has-text("Rejected")')
        ->assertSee('Rejected')
        ->assertDontSee('Pending')
        ->assertDontSee('Approved')
        ->assertPathIs('/applications');
});
