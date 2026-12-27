<?php

use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->organizer()->create();

    $event = createCompleteEventTest($this->user);
    $stand = $event->stands()->first();

    $this->applicant = User::factory()->vendor()->create();
    $this->application = $this->applicant->applications()->create([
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

it('shows empty message if no applications for users', function () {

    $this->actingAs(User::factory()->organizer()->create());

    visit('/applications')
        ->assertSee('Applications not found, come back later or select a different filter')
        ->assertPathIs('/applications')
        ->click('@browse-events-button')
        ->assertPathIs('/dashboard/events');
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

it('shows applications table for vendor users', function () {

    $this->actingAs($this->applicant);

    visit('/applications')
        ->assertSee($this->application->stand->event->name)
        ->assertSee($this->application->stand->label)
        ->assertSee('Pending')
        ->assertSee(date('M j, Y', strtotime($this->application->created_at)))
        ->assertPathIs('/applications');
});

it('redirects to application details when clicking event name for organizers', function () {
    $this->actingAs($this->user);
    visit('/applications')
        ->assertSee($this->application->stand->event->name)
        ->click($this->application->stand->event->name)
        ->assertPathIs("/applications/{$this->application->id}");
});

it('redirects to application details when clicking event name for vendors', function () {
    $this->actingAs($this->applicant);
    visit('/applications')
        ->assertSee($this->application->stand->event->name)
        ->click($this->application->stand->event->name)
        ->assertPathIs("/applications/{$this->application->id}");
});

it('redirects to application details when clicking view button for organizers', function () {
    $this->actingAs($this->user);
    visit('/applications')
        ->assertSee('View')
        ->click('View')
        ->assertPathIs("/applications/{$this->application->id}");
});

it('redirects to application details when clicking view button for vendors', function () {
    $this->actingAs($this->applicant);
    visit('/applications')
        ->assertSee('View')
        ->click('View')
        ->assertPathIs("/applications/{$this->application->id}");
});

it('shows rejected label for rejected applications for organizers', function () {
    $this->actingAs($this->user);
    $this->application->update(['status' => 'rejected']);
    visit('/applications')
        ->assertSee('Rejected')
        ->assertPathIs('/applications');
});

it('shows rejected label for rejected applications for vendors', function () {
    $this->actingAs($this->applicant);
    $this->application->update(['status' => 'rejected']);
    visit('/applications')
        ->assertSee('Rejected')
        ->assertPathIs('/applications');
});

it('shows approved label for approved applications for organizers', function () {
    $this->actingAs($this->user);
    $this->application->update(['status' => 'approved']);
    visit('/applications')
        ->assertSee('Approved')
        ->assertPathIs('/applications');
});

it('shows approved label for approved applications for vendors', function () {
    $this->actingAs($this->applicant);
    $this->application->update(['status' => 'approved']);
    visit('/applications')
        ->assertSee('Approved')
        ->assertPathIs('/applications');
});

it('does not show applications for other organizer events for organizers', function () {
    $otherOrganizer = User::factory()->organizer()->create();
    $this->actingAs($otherOrganizer);
    visit('/applications')
        ->assertDontSee($this->application->stand->event->name)
        ->assertDontSee($this->application->stand->label)
        ->assertPathIs('/applications');
});

it('filters applications by approved status for organizers', function () {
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

it('filters applications by approved status for vendors', function () {
    $this->actingAs($this->applicant);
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

it('filters applications by rejected status for organizers', function () {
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

it('filters applications by rejected status for vendors', function () {
    $this->actingAs($this->applicant);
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
