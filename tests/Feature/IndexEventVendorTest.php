<?php

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Inertia\Testing\AssertableInertia as Assert;

function createVendorIndexEvent(array $attributes = []): Event
{
    return Event::factory()
        ->for(User::factory()->organizer())
        ->create(array_merge([
            'name' => 'Upcoming Market',
            'location' => 'Community Centre',
            'category' => EventCategory::OTHER->value,
            'city' => OntarioCity::TORONTO->value,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'description' => 'A local market.',
        ], $attributes));
}

it('returns all upcoming events', function () {
    $vendor = User::factory()->vendor()->create();
    $firstEvent = createVendorIndexEvent([
        'name' => 'First Market',
        'start_date' => now()->addDay()->toDateString(),
    ]);
    $secondEvent = createVendorIndexEvent([
        'name' => 'Second Market',
        'start_date' => now()->addDays(2)->toDateString(),
    ]);
    createVendorIndexEvent([
        'name' => 'Past Market',
        'start_date' => now()->subDays(3)->toDateString(),
        'end_date' => now()->subDay()->toDateString(),
    ]);

    $this->actingAs($vendor)
        ->get(route('events.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/vendor/index')
            ->has('events', 2)
            ->where('events.0.id', $firstEvent->id)
            ->where('events.1.id', $secondEvent->id));
});

it('returns all upcoming events filtered by category', function () {
    $vendor = User::factory()->vendor()->create();
    $matchingEvent = createVendorIndexEvent([
        'category' => EventCategory::ARTS_CRAFTS->value,
    ]);
    createVendorIndexEvent([
        'category' => EventCategory::OTHER->value,
    ]);

    $this->actingAs($vendor)
        ->get(route('events.index', ['category' => EventCategory::ARTS_CRAFTS->value]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/vendor/index')
            ->has('events', 1)
            ->where('events.0.id', $matchingEvent->id)
            ->where('selectedCategory', EventCategory::ARTS_CRAFTS->value));
});

it('returns all upcoming events filtered by city', function () {
    $vendor = User::factory()->vendor()->create();
    $matchingEvent = createVendorIndexEvent([
        'city' => OntarioCity::HAMILTON->value,
    ]);
    createVendorIndexEvent([
        'city' => OntarioCity::TORONTO->value,
    ]);

    $this->actingAs($vendor)
        ->get(route('events.index', ['city' => OntarioCity::HAMILTON->value]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/vendor/index')
            ->has('events', 1)
            ->where('events.0.id', $matchingEvent->id)
            ->where('selectedCity', OntarioCity::HAMILTON->value));
});

it('returns all upcoming events filtered by category and city', function () {
    $vendor = User::factory()->vendor()->create();
    $matchingEvent = createVendorIndexEvent([
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
    ]);
    createVendorIndexEvent([
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::TORONTO->value,
    ]);
    createVendorIndexEvent([
        'category' => EventCategory::OTHER->value,
        'city' => OntarioCity::HAMILTON->value,
    ]);

    $this->actingAs($vendor)
        ->get(route('events.index', [
            'category' => EventCategory::ARTS_CRAFTS->value,
            'city' => OntarioCity::HAMILTON->value,
        ]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/vendor/index')
            ->has('events', 1)
            ->where('events.0.id', $matchingEvent->id)
            ->where('selectedCategory', EventCategory::ARTS_CRAFTS->value)
            ->where('selectedCity', OntarioCity::HAMILTON->value));
});

it('returns all upcoming events filtered by search term', function () {
    $vendor = User::factory()->vendor()->create();
    $nameMatch = createVendorIndexEvent([
        'name' => 'Autumn Festival',
        'start_date' => now()->addDay()->toDateString(),
    ]);
    $descriptionMatch = createVendorIndexEvent([
        'name' => 'Craft Market',
        'description' => 'A festival of local artists.',
        'start_date' => now()->addDays(2)->toDateString(),
    ]);
    createVendorIndexEvent([
        'name' => 'Past Market',
        'description' => 'A festival from last week.',
        'start_date' => now()->subDays(3)->toDateString(),
        'end_date' => now()->subDay()->toDateString(),
    ]);
    createVendorIndexEvent([
        'name' => 'Winter Market',
        'description' => 'Local vendors and crafts.',
    ]);

    $this->actingAs($vendor)
        ->get(route('events.index', ['search' => 'festival']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('events/vendor/index')
            ->has('events', 2)
            ->where('events.0.id', $nameMatch->id)
            ->where('events.1.id', $descriptionMatch->id)
            ->where('search', 'festival'));
});
