<?php

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

function organizerUser(): User
{
    $organizer = User::factory()->create(['role' => 'organizer']);
    Auth::login($organizer);

    return $organizer;
}

function createEvent(User $organizer, array $attributes = []): Event
{
    $eventDate = now()->startOfMonth()->addDays(14);

    return $organizer->events()->create([
        'name' => fake()->sentence(3),
        'location' => fake()->streetAddress(),
        'description' => fake()->paragraph(),
        'start_date' => $eventDate->toDateString(),
        'end_date' => $eventDate->toDateString(),
        'category' => EventCategory::ARTS_CRAFTS->value,
        'city' => OntarioCity::HAMILTON->value,
        ...$attributes,
    ]);
}

function storeFakeImage(string $name): string
{
    return UploadedFile::fake()->image($name)->store('events', 'public');
}

it('redirects guests to the login page', function () {
    $user = organizerUser();
    $event = createEvent($user);
    Auth::logout();

    visit("/events/{$event->id}/edit")
        ->assertPathIs('/login');
});

it('redirects a vendor to the 403 page', function () {
    $user = organizerUser();
    $event = createEvent($user);
    Auth::login(User::factory()->create(['role' => 'vendor']));

    visit("/events/{$event->id}/edit")
        ->assertSee('403');
});

it('forbids an organizer from editing an event that is not theirs', function () {
    $user1 = organizerUser();
    $event = createEvent($user1);

    Auth::logout();
    organizerUser();

    visit("/events/{$event->id}/edit")
        ->assertSee('403');
});

it('shows a 404 for an event that does not exist', function () {
    organizerUser();

    visit('/events/999999/edit')
        ->assertSee('404');
});

it('shows the edit form prefilled with the event data', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);
    $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft', 'description' => 'Near the entrance']);
    $categoryLabel = EventCategory::from($event->category)->label();
    $cityLabel = OntarioCity::from($event->city)->label();

    $page = visit("/events/{$event->id}/edit")
        ->assertPathIs("/events/{$event->id}/edit")
        ->assertValue('name', $event->name)
        ->assertValue('location', $event->location)
        ->assertValue('description', $event->description)
        ->assertSee($categoryLabel)
        ->assertSee($cityLabel)
        ->assertSee('Edit Event')
        ->assertSee('A1')
        ->assertSee('10 x 10 ft');

    expect($page->value('input[name="startDate"]'))->toBe($event->start_date);
    expect($page->value('input[name="endDate"]'))->toBe($event->end_date);
});

it('allows an organizer to update the event details', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);

    visit("/events/{$event->id}/edit")
        ->fill('name', 'Updated Festival')
        ->fill('location', 'Gage Park, Hamilton')
        ->fill('description', 'Updated description')
        ->click('@edit-event')
        ->assertPathIs("/events/{$event->id}/edit")
        ->assertSee('Event updated successfully.');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'user_id' => $organizer->id,
        'name' => 'Updated Festival',
        'location' => 'Gage Park, Hamilton',
        'description' => 'Updated description',
    ]);
});

it('allows an organizer to change the date of a single day event', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);
    $newDate = now()->startOfMonth()->addDays(19);

    visit("/events/{$event->id}/edit")
        ->click('#startDate')
        ->click('[data-day="'.$newDate->toDateString().'"]')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'start_date' => $newDate->toDateString(),
        'end_date' => $newDate->toDateString(),
    ]);
});

it('allows an organizer to change the dates of a multi day event', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer, [
        'start_date' => now()->startOfMonth()->addDays(14)->toDateString(),
        'end_date' => now()->startOfMonth()->addDays(15)->toDateString(),
    ]);

    $newDate = now()->startOfMonth()->addDays(19);

    visit("/events/{$event->id}/edit")
        ->click('#endDate')
        ->click('[data-day="'.$newDate->toDateString().'"]')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'start_date' => now()->startOfMonth()->addDays(14)->toDateString(),
        'end_date' => now()->startOfMonth()->addDays(19)->toDateString(),
    ]);
});

it('shows validation errors when required fields are cleared', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);

    visit("/events/{$event->id}/edit")
        ->fill('name', '')
        ->fill('location', '')
        ->click('@edit-event')
        ->assertPathIs("/events/{$event->id}/edit")
        ->assertSee('The name field is required.')
        ->assertSee('The location field is required.');

    $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => $event->name, 'location' => $event->location]);
});

it('shows a validation error when the name is too long', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);

    visit("/events/{$event->id}/edit")
        ->fill('name', str_repeat('N', 256))
        ->click('@edit-event')
        ->assertSee('The name field must not be greater than 255 characters.');

    $this->assertDatabaseHas('events', ['id' => $event->id, 'name' => $event->name, 'location' => $event->location]);
});

it('shows a validation error when the end date is before the start date', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer, [
        'start_date' => now()->startOfMonth()->addDays(14)->toDateString(),
        'end_date' => now()->startOfMonth()->addDays(15)->toDateString(),
    ]);

    $newEndDate = now()->startOfMonth()->addDays(9);

    visit("/events/{$event->id}/edit")
        ->click('#endDate')
        ->click('[data-day="'.$newEndDate->toDateString().'"]')
        ->click('@edit-event')
        ->assertSee('The end date field must be a date after or equal to start date.');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'end_date' => now()->startOfMonth()->addDays(15)->toDateString(),
    ]);
});

it('shows the existing images of the event', function () {
    Storage::fake('public');
    $organizer = organizerUser();
    $event = createEvent($organizer, [
        'image_path' => storeFakeImage('featured.jpg'),
        'map_path' => storeFakeImage('map.jpg'),
    ]);

    visit("/events/{$event->id}/edit")
        ->assertPresent('img[alt="Featured event image preview"]')
        ->assertPresent('img[alt="Event map image preview"]');
});

it('adds a new stand while keeping the existing one', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);
    $existingStand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

    visit("/events/{$event->id}/edit")
        ->fill('#standLabel', 'B2')
        ->fill('#standSize', '10 x 20 ft')
        ->fill('#standDescription', 'Large stand near the main stage')
        ->press('Add stand')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.');

    $this->assertDatabaseHas('stands', ['id' => $existingStand->id, 'event_id' => $event->id, 'label' => 'A1']);
    $this->assertDatabaseHas('stands', [
        'event_id' => $event->id,
        'label' => 'B2',
        'size' => '10 x 20 ft',
        'description' => 'Large stand near the main stage',
    ]);
});

it('updates an existing stand', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);
    $stand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

    visit("/events/{$event->id}/edit")
        ->click('button[aria-label="Edit stand A1"]')
        ->fill('#standLabel', 'A2')
        ->fill('#standSize', '12 x 12 ft')
        ->press('Update stand')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.');

    $this->assertDatabaseHas('stands', [
        'id' => $stand->id,
        'event_id' => $event->id,
        'label' => 'A2',
        'size' => '12 x 12 ft',
    ]);
    expect($event->stands()->count())->toBe(1);
});

it('deletes a removed stand and keeps the others', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);
    $removedStand = $event->stands()->create(['label' => 'A1']);
    $keptStand = $event->stands()->create(['label' => 'B2']);

    visit("/events/{$event->id}/edit")
        ->click('button[aria-label="Delete stand A1"]')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.');

    $this->assertDatabaseMissing('stands', ['id' => $removedStand->id]);
    $this->assertDatabaseHas('stands', ['id' => $keptStand->id, 'label' => 'B2']);
});

it('shows a validation error when a stand size is too long', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);
    $event->stands()->create(['label' => 'A1']);

    visit("/events/{$event->id}/edit")
        ->fill('#standLabel', 'B2')
        ->fill('#standSize', str_repeat('S', 101))
        ->press('Add stand')
        ->click('@edit-event')
        ->assertSee('The stand size field must not be greater than 100 characters.');

    expect($event->stands()->count())->toBe(1);
});

it('does not allow adding a stand without a label', function () {
    $organizer = organizerUser();
    $event = createEvent($organizer);

    visit("/events/{$event->id}/edit")
        ->fill('#standSize', '10 x 10 ft')
        ->assertDisabled('button:has-text("Add stand")')
        ->assertSee('No stands yet');
});
