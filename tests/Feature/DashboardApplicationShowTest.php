<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->stand = createCompleteEventTest($this->organizer)->stands->first();
    $this->vendor = User::factory()->vendor()->create();
    $this->application = $this->vendor->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'I would like this stand.',
    ]);
});

it('shows the application with the vendor, stand and event', function () {
    User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Me too.',
    ]);

    $this->actingAs($this->organizer)
        ->get(route('dashboard.applications.show', $this->application))
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/applications/show')
            ->where('application.message', 'I would like this stand.')
            ->where('application.vendor.email', $this->vendor->email)
            ->where('application.stand.label', $this->stand->label)
            ->where('application.event.id', $this->stand->event_id)
            ->where('application.other_pending_count', 1)
            ->where('application.is_stand_taken', false));
});

it('reports a stand already taken by another vendor', function () {
    User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Me first.',
        'status' => 'approved',
    ]);

    $this->actingAs($this->organizer)
        ->get(route('dashboard.applications.show', $this->application))
        ->assertInertia(fn (Assert $page) => $page->where('application.is_stand_taken', true));
});

it("forbids another organizer's application", function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->get(route('dashboard.applications.show', $this->application))
        ->assertForbidden();
});

it('forbids vendors', function () {
    $this->actingAs($this->vendor)
        ->get(route('dashboard.applications.show', $this->application))
        ->assertForbidden();
});

it('redirects an organizer from the vendor page to the dashboard', function () {
    $this->actingAs($this->organizer)
        ->get(route('applications.show', $this->application))
        ->assertRedirect(route('dashboard.applications.show', $this->application));
});
