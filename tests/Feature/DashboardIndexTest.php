<?php

use App\Models\Application;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->vendor = User::factory()->vendor()->create();
});

it('redirects guests to login', function () {
    $this->get(route('dashboard.index'))
        ->assertRedirect(route('login'));
});

it('forbids vendors', function () {
    $this->actingAs($this->vendor)
        ->get(route('dashboard.index'))
        ->assertForbidden();
});

it('lists only the upcoming events of the organizer', function () {
    $event = createEventTest($this->organizer);
    createEventTest($this->organizer, true);
    createEventTest(User::factory()->organizer()->create());

    $this->actingAs($this->organizer)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/index')
            ->has('events', 1)
            ->where('events.0.id', $event->id)
            ->where('hasPastEvents', true));
});

it('lists the five soonest upcoming events', function () {
    $ids = collect(range(1, 6))->map(function (int $daysAhead) {
        $event = createEventTest($this->organizer);
        $event->update(['start_date' => now()->addDays($daysAhead), 'end_date' => now()->addDays($daysAhead)]);

        return $event->id;
    });

    $this->actingAs($this->organizer)
        ->get(route('dashboard.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('events', 5)
            ->where('events.0.id', $ids->first())
            ->where('events.4.id', $ids->get(4)));
});

it('counts each stand as taken, pending or open', function () {
    [$taken, $pending] = createEventTest($this->organizer)->stands()->createMany([
        ['label' => 'Taken'],
        ['label' => 'Pending'],
        ['label' => 'Rejected only'],
        ['label' => 'Untouched'],
    ]);
    $this->vendor->applications()->create(['stand_id' => $taken->id, 'message' => 'Hi', 'status' => 'approved']);
    $this->vendor->applications()->create(['stand_id' => $pending->id, 'message' => 'Hi', 'status' => 'pending']);
    User::factory()->vendor()->create()->applications()->create(['stand_id' => $pending->id, 'message' => 'Hi', 'status' => 'pending']);

    $this->actingAs($this->organizer)
        ->get(route('dashboard.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('events.0.taken', 1)
            ->where('events.0.pending', 1)
            ->where('events.0.open', 2)
            ->where('waitingCount', 2));
});

it('shows the five applications that have waited longest', function () {
    $stand = createCompleteEventTest($this->organizer)->stands()->first();
    $ids = collect(range(1, 6))->map(function (int $daysAgo) use ($stand) {
        $application = User::factory()->vendor()->create()->applications()
            ->create(['stand_id' => $stand->id, 'message' => 'Hi', 'status' => 'pending']);
        $application->forceFill(['created_at' => now()->subDays($daysAgo)])->save();

        return $application->id;
    });

    $this->actingAs($this->organizer)
        ->get(route('dashboard.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('waitingCount', 6)
            ->has('waiting', 5)
            ->where('waiting.0.id', $ids->last())
            ->where('waiting.4.id', $ids->get(1)));
});

it('leaves out decided, past and other organizers applications', function (string $case) {
    $event = match ($case) {
        'decided' => createEventTest($this->organizer),
        'past' => createEventTest($this->organizer, true),
        'another organizer' => createEventTest(User::factory()->organizer()->create()),
    };
    $stand = $event->stands()->create(['label' => 'A']);
    Application::create([
        'stand_id' => $stand->id,
        'user_id' => $this->vendor->id,
        'message' => 'Hi',
        'status' => $case === 'decided' ? 'rejected' : 'pending',
    ]);

    $this->actingAs($this->organizer)
        ->get(route('dashboard.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('waitingCount', 0)
            ->has('waiting', 0));
})->with(['decided', 'past', 'another organizer']);
