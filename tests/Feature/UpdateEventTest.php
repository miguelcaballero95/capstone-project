<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function createEventWithImages(User $user): Event
{
    Storage::disk('public')->put('events/old-featured.jpg', 'featured');
    Storage::disk('public')->put('events/old-map.jpg', 'map');

    return $user->events()->create([
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'start_date' => '2026-07-18',
        'end_date' => '2026-07-18',
        'image_path' => 'events/old-featured.jpg',
        'map_path' => 'events/old-map.jpg',
    ]);
}

function createEventWithStands(User $user): Event
{
    $event = $user->events()->create([
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'start_date' => '2026-07-18',
        'end_date' => '2026-07-18',
        'description' => 'Original description',
    ]);

    $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft', 'description' => 'Near entrance']);
    $event->stands()->create(['label' => 'B2', 'size' => '10 x 20 ft', 'description' => 'Near stage']);

    return $event;
}

function eventPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
    ], $overrides);
}

function organizer(): User
{
    return User::factory()->create(['role' => 'organizer']);
}

// Access control

it('redirects guests to the login page and leaves the event unchanged', function () {
    $event = createEventWithStands(organizer());

    $this->patch(route('events.update', $event), eventPayload(['name' => 'Hacked']))
        ->assertRedirect(route('login'));

    expect($event->fresh()->name)->toBe('Hamilton Summer Festival');
});

it('forbids vendors from updating an event', function () {
    $event = createEventWithStands(organizer());
    $vendor = User::factory()->create(['role' => 'vendor']);

    $this->actingAs($vendor)
        ->patch(route('events.update', $event), eventPayload(['name' => 'Hacked']))
        ->assertForbidden();

    expect($event->fresh()->name)->toBe('Hamilton Summer Festival');
});

it("forbids organizers from updating another organizer's event", function () {
    Storage::fake('public');
    $event = createEventWithImages(organizer());
    $event->stands()->create(['label' => 'A1']);
    $otherOrganizer = organizer();

    $this->actingAs($otherOrganizer)
        ->patch(route('events.update', $event), eventPayload([
            'name' => 'Hacked',
            'removeFeaturedImage' => '1',
            'removeMapImage' => '1',
            'stands' => [],
        ]))
        ->assertForbidden();

    $event->refresh();

    expect($event->name)->toBe('Hamilton Summer Festival')
        ->and($event->image_path)->toBe('events/old-featured.jpg')
        ->and($event->map_path)->toBe('events/old-map.jpg')
        ->and($event->stands()->count())->toBe(1);

    Storage::disk('public')->assertExists('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('returns not found when the event does not exist', function () {
    $this->actingAs(organizer())
        ->patch(route('events.update', 9999), eventPayload())
        ->assertNotFound();
});

// Success cases

it('updates the event fields and redirects to the edit page', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'name' => 'Toronto Winter Market',
            'location' => 'Nathan Phillips Square',
            'startDate' => '2026-12-01',
            'endDate' => '2026-12-05',
            'description' => 'A multi-day winter market.',
        ]))
        ->assertRedirect(route('events.edit', $event))
        ->assertSessionHas('success', 'Event updated successfully.');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'user_id' => $user->id,
        'name' => 'Toronto Winter Market',
        'location' => 'Nathan Phillips Square',
        'start_date' => '2026-12-01',
        'end_date' => '2026-12-05',
        'description' => 'A multi-day winter market.',
    ]);
});

it('clears the description when it is not sent', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload())
        ->assertRedirect(route('events.edit', $event));

    expect($event->fresh()->description)->toBeNull();
});

// Validation failures

it('rejects the update when required fields are empty', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), [
            'name' => '',
            'location' => '',
            'startDate' => '',
            'endDate' => '',
        ])
        ->assertSessionHasErrors(['name', 'location', 'startDate', 'endDate']);

    expect($event->fresh()->name)->toBe('Hamilton Summer Festival');
});

it('rejects invalid and oversized non-file fields', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'name' => str_repeat('N', 256),
            'location' => ['invalid' => 'type'],
            'startDate' => 'not-a-date',
            'description' => ['invalid' => 'type'],
        ]))
        ->assertSessionHasErrors(['name', 'location', 'startDate', 'description']);

    expect($event->fresh()->name)->toBe('Hamilton Summer Festival');
});

it('rejects an end date before the start date', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'startDate' => '2026-07-18',
            'endDate' => '2026-07-17',
        ]))
        ->assertSessionHasErrors(['endDate']);

    expect($event->fresh()->end_date)->toBe('2026-07-18');
});

it('rejects non-image files and keeps the existing images', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'featuredImage' => UploadedFile::fake()->create('featured.txt', 100, 'text/plain'),
            'mapImage' => UploadedFile::fake()->create('map.txt', 100, 'text/plain'),
        ]))
        ->assertSessionHasErrors(['featuredImage', 'mapImage']);

    expect($event->fresh()->image_path)->toBe('events/old-featured.jpg');

    Storage::disk('public')->assertExists('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('rejects images larger than 2MB', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'featuredImage' => UploadedFile::fake()->image('big-featured.jpg')->size(3000),
            'mapImage' => UploadedFile::fake()->image('big-map.jpg')->size(3000),
        ]))
        ->assertSessionHasErrors(['featuredImage', 'mapImage']);

    Storage::disk('public')->assertExists('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('rejects non-boolean removal flags and keeps the images', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'removeFeaturedImage' => 'yes',
            'removeMapImage' => 'yes',
        ]))
        ->assertSessionHasErrors(['removeFeaturedImage', 'removeMapImage']);

    Storage::disk('public')->assertExists('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('rejects invalid stand fields and leaves the existing stands unchanged', function () {
    $user = organizer();
    $event = createEventWithStands($user);
    $standId = $event->stands()->first()->id;

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [
                ['id' => $standId, 'label' => ''],
                ['label' => str_repeat('L', 101), 'size' => str_repeat('S', 101), 'description' => ['invalid' => 'type']],
            ],
        ]))
        ->assertSessionHasErrors([
            'stands.0.label',
            'stands.1.label',
            'stands.1.size',
            'stands.1.description',
        ]);

    expect($event->stands()->pluck('label')->all())->toBe(['A1', 'B2']);
});

it('rejects a stand id that belongs to another event', function () {
    $user = organizer();
    $event = createEventWithStands($user);
    $foreignStand = createEventWithStands(organizer())->stands()->first();

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [['id' => $foreignStand->id, 'label' => 'Hijacked']],
        ]))
        ->assertSessionHasErrors(['stands.0.id']);

    expect($foreignStand->fresh()->label)->toBe('A1')
        ->and($event->stands()->count())->toBe(2);
});

it('rejects a non-integer stand id', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [['id' => 'abc', 'label' => 'A1']],
        ]))
        ->assertSessionHasErrors(['stands.0.id']);

    expect($event->stands()->count())->toBe(2);
});

// Images

it('removes the images when the removal flags are sent', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'removeFeaturedImage' => '1',
            'removeMapImage' => '1',
        ]))
        ->assertRedirect(route('events.edit', $event));

    $event->refresh();

    expect($event->image_path)->toBeNull()
        ->and($event->map_path)->toBeNull();

    Storage::disk('public')->assertMissing('events/old-featured.jpg');
    Storage::disk('public')->assertMissing('events/old-map.jpg');
});

it('removes only the featured image when only its flag is sent', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload(['removeFeaturedImage' => '1']))
        ->assertRedirect(route('events.edit', $event));

    $event->refresh();

    expect($event->image_path)->toBeNull()
        ->and($event->map_path)->toBe('events/old-map.jpg');

    Storage::disk('public')->assertMissing('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('keeps the images when no file or removal flag is sent', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload())
        ->assertRedirect(route('events.edit', $event));

    $event->refresh();

    expect($event->image_path)->toBe('events/old-featured.jpg')
        ->and($event->map_path)->toBe('events/old-map.jpg');

    Storage::disk('public')->assertExists('events/old-featured.jpg');
    Storage::disk('public')->assertExists('events/old-map.jpg');
});

it('replaces the images with new uploads and deletes the old files', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'featuredImage' => UploadedFile::fake()->image('new-featured.jpg'),
            'mapImage' => UploadedFile::fake()->image('new-map.jpg'),
        ]))
        ->assertRedirect(route('events.edit', $event));

    $event->refresh();

    expect($event->image_path)->not->toBe('events/old-featured.jpg')
        ->and($event->map_path)->not->toBe('events/old-map.jpg');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertExists($event->map_path);
    Storage::disk('public')->assertMissing('events/old-featured.jpg');
    Storage::disk('public')->assertMissing('events/old-map.jpg');
});

it('uploads images for an event that had none', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'featuredImage' => UploadedFile::fake()->image('featured.jpg'),
            'mapImage' => UploadedFile::fake()->image('map.jpg'),
        ]))
        ->assertRedirect(route('events.edit', $event));

    $event->refresh();

    expect($event->image_path)->toStartWith('events/')
        ->and($event->map_path)->toStartWith('events/');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertExists($event->map_path);
});

it('prefers a new upload over the removal flag', function () {
    Storage::fake('public');
    $user = organizer();
    $event = createEventWithImages($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'featuredImage' => UploadedFile::fake()->image('new-featured.jpg'),
            'removeFeaturedImage' => '1',
        ]))
        ->assertRedirect(route('events.edit', $event));

    $event->refresh();

    expect($event->image_path)->toStartWith('events/')
        ->and($event->image_path)->not->toBe('events/old-featured.jpg');

    Storage::disk('public')->assertExists($event->image_path);
    Storage::disk('public')->assertMissing('events/old-featured.jpg');
});

// Stands

it('updates existing stands by id', function () {
    $user = organizer();
    $event = createEventWithStands($user);
    [$first, $second] = $event->stands()->orderBy('id')->get()->all();

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [
                ['id' => $first->id, 'label' => 'A1-renamed', 'size' => '5 x 5 ft', 'description' => 'Updated'],
                ['id' => $second->id, 'label' => 'B2-renamed'],
            ],
        ]))
        ->assertRedirect(route('events.edit', $event));

    expect($event->stands()->count())->toBe(2);

    $this->assertDatabaseHas('stands', [
        'id' => $first->id,
        'event_id' => $event->id,
        'label' => 'A1-renamed',
        'size' => '5 x 5 ft',
        'description' => 'Updated',
    ]);

    $this->assertDatabaseHas('stands', [
        'id' => $second->id,
        'label' => 'B2-renamed',
        'size' => null,
        'description' => null,
    ]);
});

it('adds new stands alongside the existing ones', function () {
    $user = organizer();
    $event = createEventWithStands($user);
    [$first, $second] = $event->stands()->orderBy('id')->get()->all();

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [
                ['id' => $first->id, 'label' => 'A1'],
                ['id' => $second->id, 'label' => 'B2'],
                ['label' => 'C3', 'size' => '8 x 8 ft', 'description' => 'New stand'],
            ],
        ]))
        ->assertRedirect(route('events.edit', $event));

    expect($event->stands()->count())->toBe(3);

    $this->assertDatabaseHas('stands', [
        'event_id' => $event->id,
        'label' => 'C3',
        'size' => '8 x 8 ft',
        'description' => 'New stand',
    ]);
});

it('deletes stands that are omitted from the payload', function () {
    $user = organizer();
    $event = createEventWithStands($user);
    [$first, $second] = $event->stands()->orderBy('id')->get()->all();

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [['id' => $first->id, 'label' => 'A1']],
        ]))
        ->assertRedirect(route('events.edit', $event));

    $this->assertDatabaseHas('stands', ['id' => $first->id]);
    $this->assertDatabaseMissing('stands', ['id' => $second->id]);
});

it('deletes all stands when no stands are sent', function () {
    $user = organizer();
    $event = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload())
        ->assertRedirect(route('events.edit', $event));

    expect($event->stands()->count())->toBe(0);
});

it('does not touch the stands of other events', function () {
    $user = organizer();
    $event = createEventWithStands($user);
    $otherEvent = createEventWithStands($user);

    $this->actingAs($user)
        ->patch(route('events.update', $event), eventPayload([
            'stands' => [['label' => 'Only one']],
        ]))
        ->assertRedirect(route('events.edit', $event));

    expect($event->stands()->pluck('label')->all())->toBe(['Only one'])
        ->and($otherEvent->stands()->pluck('label')->all())->toBe(['A1', 'B2']);
});
