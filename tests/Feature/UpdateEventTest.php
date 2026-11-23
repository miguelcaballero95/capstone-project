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

function eventPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
    ], $overrides);
}

it('removes the images when the removal flags are sent', function () {
    Storage::fake('public');
    $user = User::factory()->create(['role' => 'organizer']);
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

it('keeps the images when no file or removal flag is sent', function () {
    Storage::fake('public');
    $user = User::factory()->create(['role' => 'organizer']);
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
    $user = User::factory()->create(['role' => 'organizer']);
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
