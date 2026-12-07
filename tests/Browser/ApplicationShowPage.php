<?php

use App\Models\User;

it('loads the application show page', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit("/applications/{$application->id}")
        ->assertSee('Back to applications')
        ->assertPathIs("/applications/{$application->id}");
});

it('redirects to login page if not logged in', function () {
    visit('/applications/1')
        ->assertPathIs('/login');
});

it('shows 404 page if application does not exist', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    visit('/applications/999')
        ->assertSee('404')
        ->assertPathIs('/applications/999');
});

it('shows general application details', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit("/applications/{$application->id}")
        ->assertSee($application->stand->event->name)
        ->assertSee($application->stand->label)
        ->assertSee($application->message)
        ->assertSee(date('M j, Y', strtotime($application->created_at)))
        ->assertSee('Pending');
});

it('shows applicant details for organier users', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit("/applications/{$application->id}")
        ->assertSee($applicant->first_name)
        ->assertSee($applicant->last_name)
        ->assertSee($applicant->business_name)
        ->assertSee($applicant->email);
});

it('shows review form for organizer users when the application is pending', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit("/applications/{$application->id}")
        ->assertSee('Review')
        ->assertSee('This action is irreversible.')
        ->assertSee('Submit review');
});

it('does not show review form for organizer users when the application rejected', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
        'status' => 'rejected',
    ]);

    visit("/applications/{$application->id}")
        ->assertDontSee('Review')
        ->assertDontSee('This action is irreversible.')
        ->assertDontSee('Submit review');
});

it('does not show review form for organizer users when the application approved', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
        'status' => 'approved',
    ]);

    visit("/applications/{$application->id}")
        ->assertDontSee('Review')
        ->assertDontSee('This action is irreversible.')
        ->assertDontSee('Submit review');
});

it('updates the application status when the review form is submitted', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit("/applications/{$application->id}")
        ->assertSee('Pending')
        ->click('#review')
        ->click('[role="option"]:has-text("Approve application")')
        ->press('Submit review')
        ->assertSee('Application status updated successfully.');
});

it('shows validation error when the review form is submitted without selecting a status', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit("/applications/{$application->id}")
        ->assertSee('Pending')
        ->press('Submit review')
        ->assertSee('The status field is required.')
        ->assertSee('Pending');
});
