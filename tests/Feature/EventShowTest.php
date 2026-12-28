<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->event = createCompleteEventTest($this->organizer);
});

it('hides the stands and the organizer email from guests', function () {
    $this->get(route('events.show', $this->event))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/show')
            ->where('event.organizer.business_name', $this->organizer->business_name)
            ->missing('event.organizer.email')
            ->missing('event.stands'));
});

it('shows the stands and the organizer email to logged in users', function (string $role) {
    $this->actingAs(User::factory()->{$role}()->create())
        ->get(route('events.show', $this->event))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('event.organizer.email', $this->organizer->email)
            ->has('event.stands', 2));
})->with(['vendor', 'organizer']);

it('returns a guest to the event after logging in', function () {
    $vendor = User::factory()->vendor()->create(['password' => 'Password123!']);

    $this->get(route('events.show', $this->event));

    $this->post('/login', ['email' => $vendor->email, 'password' => 'Password123!'])
        ->assertRedirect(route('events.show', $this->event));
});

it('returns a guest to the event after registering as a vendor', function () {
    $this->get(route('events.show', $this->event));

    $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password123!',
    ])->assertRedirect(route('events.show', $this->event));
});

it('sends a vendor only their own application for a stand', function () {
    $vendor = User::factory()->vendor()->create();
    $otherVendor = User::factory()->vendor()->create();
    [$first, $second] = $this->event->stands()->orderBy('id')->get();

    $application = $vendor->applications()->create(['stand_id' => $first->id, 'message' => 'Mine']);
    $otherVendor->applications()->create(['stand_id' => $second->id, 'message' => 'Theirs']);

    $this->actingAs($vendor)
        ->get(route('events.show', $this->event))
        ->assertInertia(fn (Assert $page) => $page
            ->where('event.stands.0.application.id', $application->id)
            ->where('event.stands.0.application.status', 'pending')
            ->where('event.stands.1.application', null));
});
