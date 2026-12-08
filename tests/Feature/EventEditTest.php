<?php

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function createCompleteEvent(User $user): Event
{
    $eventDate = now()->startOfMonth()->addDays(14);
    Storage::disk('public')->put('events/old-featured.jpg', 'featured');
    Storage::disk('public')->put('events/old-map.jpg', 'map');

    $event = $user->events()->create([
        'name' => fake()->sentence(3),
        'location' => fake()->streetAddress(),
        'start_date' => $eventDate->toDateString(),
        'end_date' => $eventDate->toDateString(),
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::TORONTO->value,
        'description' => fake()->paragraph(3),
        'image_path' => 'events/old-featured.jpg',
        'map_path' => 'events/old-map.jpg',
    ]);

    $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft', 'description' => 'Near entrance']);
    $event->stands()->create(['label' => 'B2', 'size' => '10 x 20 ft', 'description' => 'Near stage']);

    return $event;
}

function createOrganizer(): User
{
    return User::factory()->create(['role' => 'organizer']);
}

// Access control
it('forbids non-authenticated users from updating an event', function () {

    $event = createCompleteEvent(createOrganizer());

    $this->patch(route('events.update', $event), [
        'name' => 'Something',
    ])->assertRedirect(route('login'));

    expect($event->fresh()->name)->not->toBe('Hacked');
});

it('forbids vendors from updating an event', function () {
    $event = createCompleteEvent(createOrganizer());
    $vendor = User::factory()->create(['role' => 'vendor']);

    $this->actingAs($vendor)
        ->patch(route('events.update', $event), [
            'name' => 'Hacked',
        ])
        ->assertForbidden();

    expect($event->fresh()->name)->not->toBe('Hacked');
});

it('forbids organizers from updating another organizer event', function () {
    $event = createCompleteEvent(createOrganizer());
    $otherOrganizer = createOrganizer();

    $this->actingAs($otherOrganizer)
        ->patch(route('events.update', $event), [
            'name' => 'Hacked',
        ])
        ->assertForbidden();

    $event->refresh();

    expect($event->name)->not->toBe('Hacked');
});

it('returns not found when the event does not exist', function () {
    $this->actingAs(createOrganizer())
        ->patch(route('events.update', 9999), [
            'name' => 'Hacked',
        ])
        ->assertNotFound();
});

it('updates the required fields and redirects to the edit page', function () {
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
        ])
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHas('success', 'Event updated successfully.');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'user_id' => $user->id,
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
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
            'featuredImage' => UploadedFile::fake()->image('new-featured.jpg'),
        ])
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHas('success', 'Event updated successfully.');

    $event->refresh();

    expect($event->image_path)->not->toBe('events/old-featured.jpg')
        ->and($event->image_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertMissing('events/old-featured.jpg');
});

it('updates the map image when new file is updated', function () {

    Storage::fake('public');
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
            'city' => OntarioCity::HAMILTON->value,
            'mapImage' => UploadedFile::fake()->image('new-map.jpg'),
        ])
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHas('success', 'Event updated successfully.');

    $event->refresh();

    expect($event->image_path)->not->toBe('events/old-map.jpg')
        ->and($event->image_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertMissing('events/old-map.jpg');
});

it('updates the stands when a new one is sent', function () {

    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHas('success', 'Event updated successfully.');

    $this->assertDatabaseHas('stands', [
        'event_id' => $event->id,
        'label' => 'C3',
        'size' => '8 x 8 ft',
        'description' => 'New stand',
    ]);
});

it('updates an existing stand', function () {

    $user = createOrganizer();
    $event = createCompleteEvent($user);
    $stand = $event->stands()->first();

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHas('success', 'Event updated successfully.');

    $this->assertDatabaseHas('stands', [
        'id' => $stand->id,
        'event_id' => $event->id,
        'label' => 'A1-renamed',
        'size' => '5 x 5 ft',
        'description' => 'Updated',
    ]);
});

it('rejects the update when required fields are empty', function () {
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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

it('rejects invalid and oversized non-file fields', function () {
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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

it('rejects an end date before the start date', function () {
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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

it('rejects non-image files and keeps the existing images', function () {
    Storage::fake('public');
    $user = createOrganizer();
    $event = createCompleteEvent($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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

    expect($event->fresh()->image_path)->toBe('events/old-featured.jpg');

    Storage::disk('public')->assertExists('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('rejects invalid stand fields and leaves the existing stands unchanged', function () {
    $user = createOrganizer();
    $event = createCompleteEvent($user);
    $standId = $event->stands()->first()->id;

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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

    expect($event->stands()->pluck('label')->all())->toBe(['A1', 'B2']);
});

it('rejects a stand id that belongs to another event', function () {
    $user = createOrganizer();
    $event = createCompleteEvent($user);
    $foreignStand = createCompleteEvent(createOrganizer())->stands()->first();

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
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

    expect($foreignStand->fresh()->label)->toBe('A1')
        ->and($event->stands()->count())->toBe(2);
});
