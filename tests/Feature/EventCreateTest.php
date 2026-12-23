<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the event creation page for organizer', function () {
    $user = User::factory()->organizer()->create();
    $this->actingAs($user);

    $this->get(route('dashboard.events.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('dashboard/events/create'));

});

it('forbids a vendor from visiting the event creation page', function () {
    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    $this->get(route('dashboard.events.create'))->assertStatus(403);
});

it('redirects a guest to the login page when trying to visit the event creation page', function () {
    $this->get(route('dashboard.events.create'))->assertRedirect(route('login'));
});

it('creates an event with the required information', function () {
    $user = User::factory()->organizer()->create();

    $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,

    ])->assertRedirect(route('dashboard.events.index'));

    $this->assertDatabaseHas('events', [
        'user_id' => $user->id,
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park',
        'start_date' => '2026-07-18',
        'end_date' => '2026-07-18',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,
    ]);
});

it('does not create an event when the user is not authenticated', function () {
    $this->post(route('dashboard.events.store'), [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,
    ])->assertRedirect(route('login'));

    $this->assertDatabaseCount('events', 0);
});

it('forbids vendors from creating an event', function () {
    $user = User::factory()->vendor()->create();

    $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'city' => OntarioCity::HAMILTON->value,
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
    ])->assertForbidden();
    $this->assertDatabaseCount('events', 0);
});

it('fails to create an event when required fields are empty', function () {
    $user = User::factory()->organizer()->create();

    $response = $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => '',
        'location' => '',
        'startDate' => '',
        'endDate' => '',
        'category' => '',
        'city' => '',
    ]);

    $response->assertSessionHasErrors([
        'name',
        'location',
        'startDate',
        'endDate',
        'category',
        'city',
    ]);

    $this->assertDatabaseCount('events', 0);
});

it('fails to create an event with invalid empty and oversized non-file fields', function () {
    $user = User::factory()->organizer()->create();

    $response = $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => str_repeat('N', 256),
        'location' => ['invalid' => 'type'],
        'city' => 'no city',
        'startDate' => 'not-a-date',
        'endDate' => '',
        'category' => 'invalid-category',
        'description' => ['invalid' => 'type'],
        'stands' => [
            [
                'label' => '',
                'size' => str_repeat('S', 256),
                'description' => ['invalid' => 'type'],
            ],
        ],
    ]);

    $response->assertSessionHasErrors([
        'name',
        'location',
        'startDate',
        'endDate',
        'category',
        'city',
        'description',
        'stands.*.label',
        'stands.*.size',
        'stands.*.description',
    ]);

    $this->assertDatabaseCount('events', 0);
});

it('creates an event with a featured image and map image', function () {
    Storage::fake('public');

    $user = User::factory()->organizer()->create();
    $featuredImage = UploadedFile::fake()->image('featured-image.jpg');
    $mapImage = UploadedFile::fake()->image('map-image.jpg');

    $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,
        'featuredImage' => $featuredImage,
        'mapImage' => $mapImage,
    ])->assertRedirect(route('dashboard.events.index'));

    $event = $user->events()->latest()->firstOrFail();

    expect($event->image_path)->toStartWith('events/')
        ->and($event->map_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertExists($event->map_path);
});

it('fails to create an event with non-image files', function () {
    $user = User::factory()->organizer()->create();

    $response = $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,
        'featuredImage' => UploadedFile::fake()->create('featured-image.txt', 100, 'text/plain'),
        'mapImage' => UploadedFile::fake()->create('map-image.txt', 100, 'text/plain'),
    ]);

    $response->assertSessionHasErrors([
        'featuredImage',
        'mapImage',
    ]);

    $this->assertDatabaseCount('events', 0);
});

it('creates an event with all fields and two related stands in order', function () {
    Storage::fake('public');

    $user = User::factory()->organizer()->create();
    $featuredImage = UploadedFile::fake()->image('featured-image.jpg');
    $mapImage = UploadedFile::fake()->image('map-image.jpg');

    $this->actingAs($user)->post(route('dashboard.events.store'), [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-19',
        'city' => OntarioCity::HAMILTON->value,
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'description' => 'A summer festival featuring local vendors and live music.',
        'featuredImage' => $featuredImage,
        'mapImage' => $mapImage,
        'stands' => [
            [
                'label' => 'A1',
                'size' => '10 x 10 ft',
                'description' => 'Corner stand near the entrance.',
            ],
            [
                'label' => 'B2',
                'size' => '10 x 20 ft',
                'description' => 'Large stand near the main stage.',
            ],
        ],
    ])->assertRedirect(route('dashboard.events.index'));

    $event = $user->events()->latest()->firstOrFail();

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'user_id' => $user->id,
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'start_date' => '2026-07-18',
        'end_date' => '2026-07-19',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,
        'description' => 'A summer festival featuring local vendors and live music.',
    ]);

    expect($event->image_path)->toStartWith('events/')
        ->and($event->map_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertExists($event->map_path);

    $stands = $event->stands()->get();

    expect($stands)->toHaveCount(2)
        ->and($stands->pluck('label')->all())->toBe(['A1', 'B2'])
        ->and($stands->pluck('event_id')->unique()->all())->toBe([$event->id]);

    $this->assertDatabaseHas('stands', [
        'event_id' => $event->id,
        'label' => 'A1',
        'size' => '10 x 10 ft',
        'description' => 'Corner stand near the entrance.',
    ]);

    $this->assertDatabaseHas('stands', [
        'event_id' => $event->id,
        'label' => 'B2',
        'size' => '10 x 20 ft',
        'description' => 'Large stand near the main stage.',
    ]);
});
