<?php

use App\Models\User;

it('loads the applications page', function () {

    $this->actingAs(User::factory()->create());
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
        ->assertSee("You haven't received any applications yet")
        ->assertSee("Once someone applies to one of your stands, you'll see it here.")
        ->assertSee('Manage events')
        ->assertPathIs('/applications')
        ->click('Manage events')
        ->assertPathIs('/events');
});

it('shows applications table for organizer users', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit('/applications')
        ->assertSee($application->stand->event->name)
        ->assertSee($application->stand->label)
        ->assertSee('Pending')
        ->assertSee(date('M j, Y', strtotime($application->created_at)))
        ->assertPathIs('/applications');
});

it('redirects to application details when clicking event name', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit('/applications')
        ->assertSee($application->stand->event->name)
        ->click($application->stand->event->name)
        ->assertPathIs("/applications/{$application->id}");
});

it('redirects to application details when clicking view button', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $application = $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
    ]);

    visit('/applications')
        ->assertSee('View')
        ->click('View')
        ->assertPathIs("/applications/{$application->id}");
});

it('shows rejected label for rejected applications', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
        'status' => 'rejected',
    ]);

    visit('/applications')
        ->assertSee('Rejected')
        ->assertPathIs('/applications');
});

it('shows approved label for approved applications', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $event = createCompleteEventTest($user);
    $stand = $event->stands()->first();

    $applicant = User::factory()->vendor()->create();
    $applicant->applications()->create([
        'stand_id' => $stand->id,
        'message' => 'I would like to apply for this stand.',
        'status' => 'approved',
    ]);

    visit('/applications')
        ->assertSee('Approved')
        ->assertPathIs('/applications');
});
