<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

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

it('loads the applications page for vendors', function () {
    $this->actingAs($this->application->user)->get(route('applications.index'))
        ->assertOk();
});

it('forbids organizers', function (string $route) {
    $this->actingAs($this->user)
        ->get(route($route, [...($route === 'applications.index' ? [] : [$this->application])]))
        ->assertForbidden();
})->with(['applications.index', 'applications.show', 'applications.edit']);

it('redirects if the user is not logged in', function () {
    $this->get(route('applications.index'))
        ->assertRedirect(route('login'));
});

it('sends a vendor only their own applications, filtered by status', function () {
    $other = User::factory()->vendor()->create();
    $other->applications()->create(['stand_id' => $this->application->stand_id, 'message' => 'Theirs']);

    $this->actingAs($this->application->user)
        ->get(route('applications.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('applications.data', 1)
            ->where('applications.data.0.id', $this->application->id));

    $this->get(route('applications.index', ['status' => 'approved']))
        ->assertInertia(fn (Assert $page) => $page->has('applications.data', 0));
});
