<?php

use App\Models\Application;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    [$this->firstStand, $this->secondStand] = createCompleteEventTest($this->organizer)->stands;
});

function applyForStand(int $standId, string $status = 'pending'): Application
{
    return User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $standId,
        'message' => 'I would like this stand.',
        'status' => $status,
    ]);
}

it('redirects guests to the login page', function () {
    $this->get(route('dashboard.applications.index'))
        ->assertRedirect(route('login'));
});

it('forbids vendors', function () {
    $this->actingAs(User::factory()->vendor()->create())
        ->get(route('dashboard.applications.index'))
        ->assertForbidden();
});

it("lists only applications for the organizer's events, pending first", function () {
    $approved = applyForStand($this->firstStand->id, 'approved');
    $pending = applyForStand($this->secondStand->id);
    applyForStand(createCompleteEventTest(User::factory()->organizer()->create())->stands->first()->id);

    $this->actingAs($this->organizer)
        ->get(route('dashboard.applications.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/applications/index')
            ->where('status', null)
            ->where('stand', null)
            ->has('applications.data', 2)
            ->where('applications.data.0.id', $pending->id)
            ->where('applications.data.0.vendor_name', $pending->user->business_name)
            ->where('applications.data.1.id', $approved->id));
});

it('filters by status and stand', function () {
    applyForStand($this->firstStand->id, 'rejected');
    applyForStand($this->secondStand->id);
    $match = applyForStand($this->firstStand->id);

    $this->actingAs($this->organizer)
        ->get(route('dashboard.applications.index', ['status' => 'pending', 'stand' => $this->firstStand->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('status', 'pending')
            ->where('stand.label', $this->firstStand->label)
            ->has('applications.data', 1)
            ->where('applications.data.0.id', $match->id));
});

it('ignores an unknown status and a stand the organizer does not own', function () {
    applyForStand($this->firstStand->id);
    $foreignStand = createCompleteEventTest(User::factory()->organizer()->create())->stands->first();

    $this->actingAs($this->organizer)
        ->get(route('dashboard.applications.index', ['status' => 'unknown', 'stand' => $foreignStand->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('status', null)
            ->where('stand', null)
            ->has('applications.data', 1));
});

it('paginates ten per page and keeps the filters in page links', function () {
    foreach (range(1, 11) as $ignored) {
        applyForStand($this->firstStand->id);
    }

    $this->actingAs($this->organizer)
        ->get(route('dashboard.applications.index', ['status' => 'pending']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('applications.data', 10)
            ->where('applications.total', 11)
            ->where('applications.next_page_url', fn (string $url) => str_contains($url, 'status=pending')));
});
