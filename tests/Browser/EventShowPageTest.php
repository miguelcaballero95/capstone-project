<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;

it('loads the event show page as organizer', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $event = createEventTest($user);

    visit("/dashboard/events/{$event->id}")
        ->assertSee($event->name)
        ->assertPathIs("/dashboard/events/{$event->id}");

});

it('loads the event show page as vendor', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    $event = createEventTest(User::factory()->organizer()->create());

    visit("/events/{$event->id}")
        ->assertSee($event->name)
        ->assertPathIs("/events/{$event->id}");

});

it('asks guests to log in or register to see the stands', function () {

    $event = createCompleteEventTest(User::factory()->organizer()->create());

    visit("/events/{$event->id}")
        ->assertSee('Log in or create an account to see the stands and apply.')
        ->assertDontSee('Apply for this stand')
        ->assertNoJavaScriptErrors()
        ->click('@guest-register-link')
        ->assertPathIs('/register');

    visit("/events/{$event->id}")
        ->click('@guest-login-link')
        ->assertPathIs('/login');

});

it('lets an organizer view another organizer event without applying', function () {

    $organizer1 = User::factory()->organizer()->create();
    $organizer2 = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer2);
    $this->actingAs($organizer1);
    visit("/events/{$event->id}")
        ->assertSee('Stand 1')
        ->assertDontSee('Apply for this stand')
        ->assertPathIs("/events/{$event->id}")
        ->assertNoJavaScriptErrors();
});

it('loads the event details', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $event = createEventTest($user);

    $city = OntarioCity::tryFrom($event->city)?->label() ?? $event->city;
    $category = EventCategory::tryFrom($event->category)?->label() ?? $event->category;

    visit("/dashboard/events/{$event->id}")
        ->assertSee($event->name)
        ->assertSee($event->description)
        ->assertSee($event->location)
        ->assertSee($city)
        ->assertSee($category)
        ->assertSee(date('M j, Y', strtotime($event->start_date)))
        ->assertSee(date('M j, Y', strtotime($event->end_date)))
        ->assertPathIs("/dashboard/events/{$event->id}");

});

it('shows missing details message when event is incomplete for organizer', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $event = createEventTest($user);

    visit("/dashboard/events/{$event->id}")
        ->assertSee('Finish setting up your event')
        ->assertPathIs("/dashboard/events/{$event->id}");
});

it('does not show missing details message when event is complete for organizer', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $event = createCompleteEventTest($user);

    visit("/dashboard/events/{$event->id}")
        ->assertDontSee('Finish setting up your event')
        ->assertPathIs("/dashboard/events/{$event->id}");

});

it('does not show missing details message when event is incomplete for vendor', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    $event = createEventTest(User::factory()->organizer()->create());

    visit("/events/{$event->id}")
        ->assertDontSee('Finish setting up your event')
        ->assertPathIs("/events/{$event->id}");

});

it('shows edit icon when user is organizer', function () {

    $user = User::factory()->organizer()->create();
    $this->actingAs($user);
    $event = createEventTest($user);

    visit("/dashboard/events/{$event->id}")
        ->assertSee('Edit event')
        ->assertPathIs("/dashboard/events/{$event->id}")
        ->click('@event-edit-button')
        ->assertPathIs("/dashboard/events/{$event->id}/edit");
});

it('does not show edit icon when user is vendor', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);
    $event = createEventTest(User::factory()->organizer()->create());

    visit("/events/{$event->id}")
        ->assertDontSee('Edit event')
        ->assertPathIs("/events/{$event->id}");
});

it('shows review text for organizers when a stand has applications', function () {

    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();
    $event = createCompleteEventTest($organizer);

    $vendor->applications()->create([
        'stand_id' => $event->stands()->first()->id,
        'message' => fake()->sentence(),
    ]);

    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}")
        ->assertSee('Review')
        ->assertPathIs("/dashboard/events/{$event->id}")
        ->click('@stand-review-link')
        ->assertPathIs('/dashboard/applications')
        ->assertSee('Showing applications for');
});

it('shows apply button for vendors', function () {
    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($vendor);

    visit("/events/{$event->id}")
        ->assertSee('Apply for this stand')
        ->assertPathIs("/events/{$event->id}");
});

it('does not show apply button for organizers', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}")
        ->assertDontSee('Apply for this stand')
        ->assertPathIs("/dashboard/events/{$event->id}");
});

it('redirects to application create page when vendor clicks apply button', function () {
    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($vendor);

    visit("/events/{$event->id}")
        ->click('Apply for this stand')
        ->assertPathIs('/applications/create');
});

it('shows organizer information for vendors', function () {
    $organizer = User::factory()->organizer()->create();
    $vendor = User::factory()->vendor()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($vendor);

    visit("/events/{$event->id}")
        ->assertSee('Organizer')
        ->assertSee($organizer->business_name)
        ->assertSee($organizer->email)
        ->assertPathIs("/events/{$event->id}");
});

it('hides edit button for organizers when the event is past', function () {
    $organizer = User::factory()->organizer()->create();
    $this->actingAs($organizer);
    $event = createEventTest($organizer, true);

    visit("/dashboard/events/{$event->id}")
        ->assertDontSee('Edit event')
        ->assertPathIs("/dashboard/events/{$event->id}");
});

it('shows the application status on a stand the vendor applied for', function () {
    $vendor = User::factory()->vendor()->create();
    $event = createCompleteEventTest(User::factory()->organizer()->create());
    $vendor->applications()->create(['stand_id' => $event->stands()->first()->id, 'message' => 'Hello']);

    $this->actingAs($vendor);

    visit("/events/{$event->id}")
        ->assertSee('Pending')
        ->click('@stand-application-link')
        ->assertPathBeginsWith('/applications/');
});

it('marks a stand with an approved vendor as taken', function () {
    $event = createCompleteEventTest(User::factory()->organizer()->create());
    User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $event->stands()->first()->id,
        'message' => 'Hello',
        'status' => 'approved',
    ]);

    $this->actingAs(User::factory()->vendor()->create());

    visit("/events/{$event->id}")
        ->assertSee('Taken')
        ->assertNoJavaScriptErrors();
});
