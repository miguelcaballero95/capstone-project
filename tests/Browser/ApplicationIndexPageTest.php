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
    $this->actingAs($this->applicant);
    visit('/applications')
        ->assertSee('Applications')
        ->assertPathIs('/applications');
});

it('shows empty message if a vendor has no applications', function () {
    $this->actingAs(User::factory()->vendor()->create());

    visit('/applications')
        ->assertSee("You haven't applied for a stand yet.")
        ->click('@browse-events-button')
        ->assertPathIs('/events');
});

it('redirects to login if not logged in', function () {
    visit('/applications')
        ->assertPathIs('/login');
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

it('opens the application from its row', function () {
    $this->actingAs($this->applicant);
    visit('/applications')
        ->click('@application-link')
        ->assertPathIs("/applications/{$this->application->id}");
});

it('shows rejected label for rejected applications for vendors', function () {
    $this->actingAs($this->applicant);
    $this->application->update(['status' => 'rejected']);
    visit('/applications')
        ->assertSee('Rejected')
        ->assertPathIs('/applications');
});

it('shows approved label for approved applications for vendors', function () {
    $this->actingAs($this->applicant);
    $this->application->update(['status' => 'approved']);
    visit('/applications')
        ->assertSee('Approved')
        ->assertPathIs('/applications');
});

it('filters applications by status for vendors', function (string $status) {
    $this->actingAs($this->applicant);

    visit('/applications')
        ->click("@status-filter-{$status}")
        ->assertSee("No {$status} applications.")
        ->assertDontSee($this->application->stand->event->name)
        ->click('@show-all-button')
        ->assertSee($this->application->stand->event->name)
        ->assertNoJavaScriptErrors();
})->with(['approved', 'rejected']);
