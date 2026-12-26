<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the edit event page for the organizer', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    $this->get(route('dashboard.events.edit', $event))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('dashboard/events/edit'));
});

it('forbids a vendor to load the edit event page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs(User::factory()->vendor()->create());

    $this->get(route('dashboard.events.edit', $event))
        ->assertStatus(403);
});

it('redirects guests when trying to load the edit event page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->get(route('dashboard.events.edit', $event))
        ->assertRedirect(route('login'));
});

it('forbids an organizer from loading the edit page for another organizer event', function () {
    $organizer = User::factory()->organizer()->create();
    createCompleteEventTest($organizer);
    $organizer2 = User::factory()->organizer()->create();
    $event2 = createCompleteEventTest($organizer2);

    $this->actingAs($organizer);

    $this->get(route('dashboard.events.edit', $event2))
        ->assertStatus(403);
});

it('forbids a vendor to submit an update to an event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs(User::factory()->vendor()->create());

    $this->patch(route('dashboard.events.update', $event), [
        'name' => 'Something',
    ])->assertForbidden();

    expect($event->fresh()->name)->not->toBe('Something');
});

it('forbids a guest to submit an update to an event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->patch(route('dashboard.events.update', $event), [
        'name' => 'Something',
    ])->assertRedirect('/login');

    expect($event->fresh()->name)->not->toBe('Something');
});

it('forbids an organizer from updating another organizer event', function () {
    $event = createCompleteEventTest(User::factory()->organizer()->create());
    $otherOrganizer = User::factory()->organizer()->create();

    $this->actingAs($otherOrganizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => 'Something',
            'location' => $event->location,
            'city' => $event->city,
            'category' => $event->category,
            'startDate' => $event->start_date,
            'endDate' => $event->end_date,
        ])
        ->assertForbidden();

    expect($event->fresh()->name)->not->toBe('Something');
});

it('returns not found when the event does not exist', function () {
    $organizer = User::factory()->organizer()->create();
    createCompleteEventTest($organizer);
    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', 9999), [
            'name' => 'Something',
        ])
        ->assertNotFound();
});

it('updates the required fields and redirects to the edit page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
        ])
        ->assertRedirect(route('dashboard.events.edit', $event));

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'user_id' => $organizer->id,
        'name' => 'Toronto Winter Market',
        'location' => 'Nathan Phillips Square',
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-05',
        'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
        'city' => OntarioCity::HAMILTON->value,
    ]);
});

it('updates the featured image when new file is updated', function () {

    Storage::fake('public');
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
            'featuredImage' => UploadedFile::fake()->image('new-featured.jpg'),
        ])
        ->assertRedirect(route('dashboard.events.edit', $event));

    $previousImagePath = $event->image_path;
    $event->refresh();

    expect($event->image_path)->not->toBe($previousImagePath)
        ->and($event->image_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertMissing($previousImagePath);
});

it('updates the map image when new file is updated', function () {

    Storage::fake('public');
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
            'mapImage' => UploadedFile::fake()->image('new-map.jpg'),
        ])
        ->assertRedirect(route('dashboard.events.edit', $event));

    $previousMapPath = $event->map_path;
    $event->refresh();

    expect($event->map_path)->not->toBe($previousMapPath)
        ->and($event->map_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->map_path);
    Storage::disk('public')->assertMissing($previousMapPath);
});

it('updates the stands when a new one is sent', function () {

    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
            'stands' => [
                ['label' => 'C3', 'size' => '8 x 8 ft', 'description' => 'New stand'],
            ],
        ])
        ->assertRedirect(route('dashboard.events.edit', $event));

    $this->assertDatabaseHas('stands', [
        'event_id' => $event->id,
        'label' => 'C3',
        'size' => '8 x 8 ft',
        'description' => 'New stand',
    ]);
});

it('updates an existing stand', function () {

    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $stand = $event->stands()->first();

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'city' => OntarioCity::HAMILTON->value,
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'stands' => [
                ['id' => $stand->id, 'label' => 'A1-renamed', 'size' => '5 x 5 ft', 'description' => 'Updated'],
            ],
        ])
        ->assertRedirect(route('dashboard.events.edit', $event));

    $this->assertDatabaseHas('stands', [
        'id' => $stand->id,
        'event_id' => $event->id,
        'label' => 'A1-renamed',
        'size' => '5 x 5 ft',
        'description' => 'Updated',
    ]);
});

it('fails the update when required fields are empty', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => '',
            'location' => '',
            'startDate' => '',
            'endDate' => '',
            'category' => '',
            'city' => '',
        ])
        ->assertSessionHasErrors(['name', 'location', 'startDate', 'endDate', 'category', 'city']);

    expect($event->fresh()->name)->toBe($event->name);
});

it('fails the update when invalid values are provided', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => str_repeat('N', 256),
            'location' => ['invalid' => 'type'],
            'startDate' => 'not-a-date',
            'description' => ['invalid' => 'type'],
            'city' => ['invalid' => 'type'],
            'category' => 'invalid-category',
        ])
        ->assertSessionHasErrors(['name', 'location', 'startDate', 'description', 'category', 'city']);

    expect($event->fresh()->name)->toBe($event->name);
});

it('fails the update when an end date is before the start date', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => $event,
            'location' => $event->location,
            'description' => $event->description,
            'category' => $event->category,
            'city' => $event->city,
            'startDate' => '2026-07-18',
            'endDate' => '2026-07-17',
        ])
        ->assertSessionHasErrors(['endDate']);

    expect($event->fresh()->end_date)->toBe($event->end_date);
});

it('fails when non-image files are uploaded', function () {
    Storage::fake('public');
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => $event,
            'location' => $event->location,
            'description' => $event->description,
            'category' => $event->category,
            'city' => $event->city,
            'startDate' => $event->start_date,
            'endDate' => $event->end_date,
            'featuredImage' => UploadedFile::fake()->create('featured.txt', 100, 'text/plain'),
            'mapImage' => UploadedFile::fake()->create('map.txt', 100, 'text/plain'),
        ])
        ->assertSessionHasErrors(['featuredImage', 'mapImage']);

    expect($event->fresh()->image_path)->toBe($event->image_path)
        ->and($event->fresh()->map_path)->toBe($event->map_path);

});

it('rejects invalid stand fields and leaves the existing stands unchanged', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $standId = $event->stands()->first()->id;

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => $event,
            'location' => $event->location,
            'description' => $event->description,
            'category' => $event->category,
            'city' => $event->city,
            'startDate' => $event->start_date,
            'endDate' => $event->end_date,
            'stands' => [
                ['id' => $standId, 'label' => ''],
                [
                    'label' => str_repeat('L', 101),
                    'size' => str_repeat('S', 101),
                    'description' => ['invalid' => 'type'],
                ],
            ],
        ])
        ->assertSessionHasErrors([
            'stands.0.label',
            'stands.1.label',
            'stands.1.size',
            'stands.1.description',
        ]);

    expect($event->stands()->first()->label)->not->toBe('');
});

it('rejects a stand id that belongs to another event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $foreignStand = createCompleteEventTest(User::factory()->organizer()->create())->stands()->first();

    $this->actingAs($organizer)
        ->patch(route('dashboard.events.update', $event), [
            'name' => $event,
            'location' => $event->location,
            'description' => $event->description,
            'category' => $event->category,
            'city' => $event->city,
            'startDate' => $event->start_date,
            'endDate' => $event->end_date,
            'stands' => [['id' => $foreignStand->id, 'label' => 'Hijacked']],
        ])
        ->assertSessionHasErrors(['stands.0.id']);

    expect($foreignStand->fresh()->label)->toBe($foreignStand->label)
        ->and($event->stands()->first()->label)->not->toBe('Hijacked');
});
