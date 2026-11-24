<?php

// use App\Models\Event;
// use App\Models\User;
// use Illuminate\Http\UploadedFile;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Storage;

// // `press('Edit Event')` doesn't hit the submit button here, so target it explicitly.
// const SUBMIT_EVENT_BUTTON = 'button[type="submit"]:has-text("Edit Event")';

// // Inertia sends PATCH requests with files as multipart PATCH, which PHP does not parse, so the server
// // receives an empty body. Remove this once the edit form spoofs the method (POST + `_method=PATCH`).
// const MULTIPART_PATCH_BUG = 'Uploading files on update fails: multipart PATCH requests are not parsed by PHP.';

// function createEventForOrganizer(User $organizer, array $attributes = []): Event
// {
//     $eventDate = now()->startOfMonth()->addDays(14);

//     return $organizer->events()->create([
//         'name' => 'Hamilton Summer Festival',
//         'location' => 'Bayfront Park, Hamilton',
//         'description' => 'Original description',
//         'start_date' => $eventDate->toDateString(),
//         'end_date' => $eventDate->toDateString(),
//         ...$attributes,
//     ]);
// }

// function calendarDay(int $daysFromStartOfMonth): string
// {
//     return now()->startOfMonth()->addDays($daysFromStartOfMonth)->format('n/j/Y');
// }

// function storeFakeImage(string $name): string
// {
//     return UploadedFile::fake()->image($name)->store('events', 'public');
// }

// function loginAsOrganizer(): User
// {
//     $organizer = User::factory()->create(['role' => 'organizer']);
//     Auth::login($organizer);

//     return $organizer;
// }

// // Access and authorization

// it('redirects guests to the login page', function () {
//     $event = createEventForOrganizer(User::factory()->create(['role' => 'organizer']));

//     visit("/events/{$event->id}/edit")
//         ->assertPathIs('/login');
// });

// it('forbids an organizer from editing an event that is not theirs', function () {
//     $event = createEventForOrganizer(User::factory()->create(['role' => 'organizer']));
//     loginAsOrganizer();

//     visit("/events/{$event->id}/edit")
//         ->assertSee('403');
// });

// it('forbids a vendor from editing an event', function () {
//     $event = createEventForOrganizer(User::factory()->create(['role' => 'organizer']));
//     Auth::login(User::factory()->create(['role' => 'vendor']));

//     visit("/events/{$event->id}/edit")
//         ->assertSee('403');
// });

// it('shows a 404 for an event that does not exist', function () {
//     loginAsOrganizer();

//     visit('/events/999999/edit')
//         ->assertSee('404');
// });

// it('shows the edit form prefilled with the event data', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft', 'description' => 'Near the entrance']);

//     $page = visit("/events/{$event->id}/edit")
//         ->assertPathIs("/events/{$event->id}/edit")
//         ->assertSee('Edit Event')
//         ->assertSee('A1')
//         ->assertSee('10 x 10 ft');

//     expect($page->value('input[name="name"]'))->toBe('Hamilton Summer Festival');
//     expect($page->value('input[name="location"]'))->toBe('Bayfront Park, Hamilton');
//     expect($page->value('textarea[name="description"]'))->toBe('Original description');
// });

// // Success cases

// it('allows an organizer to update the event details', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->fill('name', 'Updated Festival')
//         ->fill('location', 'Gage Park, Hamilton')
//         ->fill('description', 'Updated description')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertPathIs("/events/{$event->id}/edit")
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('events', [
//         'id' => $event->id,
//         'user_id' => $organizer->id,
//         'name' => 'Updated Festival',
//         'location' => 'Gage Park, Hamilton',
//         'description' => 'Updated description',
//     ]);
// });

// it('allows an organizer to change the date of a single day event', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $newDate = now()->startOfMonth()->addDays(19);

//     visit("/events/{$event->id}/edit")
//         ->click('#startDate')
//         ->click('[data-day="'.calendarDay(19).'"]')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('events', [
//         'id' => $event->id,
//         'start_date' => $newDate->toDateString(),
//         'end_date' => $newDate->toDateString(),
//     ]);
// });

// it('allows an organizer to change the dates of a multi day event', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer, [
//         'start_date' => now()->startOfMonth()->addDays(14)->toDateString(),
//         'end_date' => now()->startOfMonth()->addDays(15)->toDateString(),
//     ]);

//     visit("/events/{$event->id}/edit")
//         ->click('#endDate')
//         ->click('[data-day="'.calendarDay(20).'"]')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('events', [
//         'id' => $event->id,
//         'start_date' => now()->startOfMonth()->addDays(14)->toDateString(),
//         'end_date' => now()->startOfMonth()->addDays(20)->toDateString(),
//     ]);
// });

// it('does not save changes when the organizer cancels', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->fill('name', 'Discarded Name')
//         ->click('Cancel')
//         ->assertPathIs('/events');

//     $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => 'Hamilton Summer Festival']);
// });

// // Validation and failure cases

// it('shows validation errors when required fields are cleared', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->fill('name', '')
//         ->fill('location', '')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertPathIs("/events/{$event->id}/edit")
//         ->assertSee('The name field is required.')
//         ->assertSee('The location field is required.');

//     $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => 'Hamilton Summer Festival']);
// });

// it('shows a validation error when the name is too long', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->fill('name', str_repeat('N', 256))
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('The name field must not be greater than 255 characters.');

//     $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => 'Hamilton Summer Festival']);
// });

// it('shows a validation error when the end date is before the start date', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer, [
//         'end_date' => now()->startOfMonth()->addDays(15)->toDateString(),
//     ]);

//     visit("/events/{$event->id}/edit")
//         ->click('#endDate')
//         ->click('[data-day="'.calendarDay(9).'"]')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('The end date field must be a date after or equal to start date.');

//     $this->assertDatabaseHas('events', [
//         'id' => $event->id,
//         'end_date' => now()->startOfMonth()->addDays(15)->toDateString(),
//     ]);
// });

// it('shows a validation error when the featured image is not an image', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->attach('featuredImage', public_path('robots.txt'))
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('The featured image field must be an image.');

//     $this->assertDatabaseHas('events', ['id' => $event->id, 'image_path' => null]);
// })->skip(MULTIPART_PATCH_BUG);

// // Images

// it('shows the existing images of the event', function () {
//     Storage::fake('public');
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer, [
//         'image_path' => storeFakeImage('featured.jpg'),
//         'map_path' => storeFakeImage('map.jpg'),
//     ]);

//     visit("/events/{$event->id}/edit")
//         ->assertPresent('img[alt="Featured event image preview"]')
//         ->assertPresent('img[alt="Event map image preview"]');
// });

// it('replaces the featured image and deletes the old file', function () {
//     Storage::fake('public');
//     $organizer = loginAsOrganizer();
//     $oldPath = storeFakeImage('old.jpg');
//     $event = createEventForOrganizer($organizer, ['image_path' => $oldPath]);

//     visit("/events/{$event->id}/edit")
//         ->attach('featuredImage', public_path('android-chrome-192x192.png'))
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $newPath = $event->fresh()->image_path;

//     expect($newPath)->not->toBeNull()->not->toBe($oldPath);
//     Storage::disk('public')->assertMissing($oldPath);
//     Storage::disk('public')->assertExists($newPath);
// })->skip(MULTIPART_PATCH_BUG);

// it('removes the featured image without touching the map image', function () {
//     Storage::fake('public');
//     $organizer = loginAsOrganizer();
//     $featuredPath = storeFakeImage('featured.jpg');
//     $mapPath = storeFakeImage('map.jpg');
//     $event = createEventForOrganizer($organizer, ['image_path' => $featuredPath, 'map_path' => $mapPath]);

//     visit("/events/{$event->id}/edit")
//         ->click('button[aria-label="Remove Featured event image"]')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('events', ['id' => $event->id, 'image_path' => null, 'map_path' => $mapPath]);
//     Storage::disk('public')->assertMissing($featuredPath);
//     Storage::disk('public')->assertExists($mapPath);
// });

// it('removes the map image', function () {
//     Storage::fake('public');
//     $organizer = loginAsOrganizer();
//     $mapPath = storeFakeImage('map.jpg');
//     $event = createEventForOrganizer($organizer, ['map_path' => $mapPath]);

//     visit("/events/{$event->id}/edit")
//         ->click('button[aria-label="Remove Event map image"]')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('events', ['id' => $event->id, 'map_path' => null]);
//     Storage::disk('public')->assertMissing($mapPath);
// });

// it('adds images to an event that has none', function () {
//     Storage::fake('public');
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->attach('featuredImage', public_path('android-chrome-192x192.png'))
//         ->attach('mapImage', public_path('android-chrome-512x512.png'))
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $event->refresh();

//     expect($event->image_path)->not->toBeNull();
//     expect($event->map_path)->not->toBeNull();
//     Storage::disk('public')->assertExists($event->image_path);
//     Storage::disk('public')->assertExists($event->map_path);
// })->skip(MULTIPART_PATCH_BUG);

// // Stands

// it('adds a new stand while keeping the existing one', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $existingStand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

//     visit("/events/{$event->id}/edit")
//         ->fill('#standLabel', 'B2')
//         ->fill('#standSize', '10 x 20 ft')
//         ->fill('#standDescription', 'Large stand near the main stage')
//         ->press('Add stand')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('stands', ['id' => $existingStand->id, 'event_id' => $event->id, 'label' => 'A1']);
//     $this->assertDatabaseHas('stands', [
//         'event_id' => $event->id,
//         'label' => 'B2',
//         'size' => '10 x 20 ft',
//         'description' => 'Large stand near the main stage',
//     ]);
// });

// it('updates an existing stand in place', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $stand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

//     visit("/events/{$event->id}/edit")
//         ->click('button[aria-label="Edit stand A1"]')
//         ->fill('#standLabel', 'A2')
//         ->fill('#standSize', '12 x 12 ft')
//         ->press('Update stand')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseHas('stands', [
//         'id' => $stand->id,
//         'event_id' => $event->id,
//         'label' => 'A2',
//         'size' => '12 x 12 ft',
//     ]);
//     expect($event->stands()->count())->toBe(1);
// });

// it('deletes a removed stand and keeps the others', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $removedStand = $event->stands()->create(['label' => 'A1']);
//     $keptStand = $event->stands()->create(['label' => 'B2']);

//     visit("/events/{$event->id}/edit")
//         ->click('button[aria-label="Delete stand A1"]')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.');

//     $this->assertDatabaseMissing('stands', ['id' => $removedStand->id]);
//     $this->assertDatabaseHas('stands', ['id' => $keptStand->id, 'label' => 'B2']);
// });

// it('deletes all stands when every stand is removed', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $event->stands()->create(['label' => 'A1']);

//     visit("/events/{$event->id}/edit")
//         ->click('button[aria-label="Delete stand A1"]')
//         ->assertSee('No stands yet')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('Event updated successfully.')
//         ->assertSee('No stands yet');

//     expect($event->stands()->count())->toBe(0);
// });

// it('shows a validation error when a stand size is too long', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);
//     $event->stands()->create(['label' => 'A1']);

//     visit("/events/{$event->id}/edit")
//         ->fill('#standLabel', 'B2')
//         ->fill('#standSize', str_repeat('S', 101))
//         ->press('Add stand')
//         ->click(SUBMIT_EVENT_BUTTON)
//         ->assertSee('The stand size field must not be greater than 100 characters.');

//     expect($event->stands()->count())->toBe(1);
// });

// it('does not allow adding a stand without a label', function () {
//     $organizer = loginAsOrganizer();
//     $event = createEventForOrganizer($organizer);

//     visit("/events/{$event->id}/edit")
//         ->fill('#standSize', '10 x 10 ft')
//         ->assertDisabled('button:has-text("Add stand")')
//         ->assertSee('No stands yet');
// });
