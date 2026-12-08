<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->event = createCompleteEventTest($this->organizer);

});

it('loads the edit event page for the organizer', function () {
    $this->actingAs($this->organizer);

    visit("/events/{$this->event->id}/edit")
        ->assertPathIs("/events/{$this->event->id}/edit")
        ->assertSee('Edit Event');
});

it('forbids a vendor to edit an event', function () {

    $this->actingAs(User::factory()->vendor()->create());

    visit("/events/{$this->event->id}/edit")
        ->assertSee('403');
});

it('forbids an organizer from editing another organizer event', function () {
    $organizer2 = User::factory()->organizer()->create();
    $event2 = createCompleteEventTest($organizer2);

    $this->actingAs($this->organizer);

    visit("/events/{$event2->id}/edit")
        ->assertSee('403');
});

it('redirects guests to the login page', function () {
    visit("/events/{$this->event->id}/edit")
        ->assertPathIs('/login');
});

it('shows a 404 for an event that does not exist', function () {
    $this->actingAs($this->organizer);

    visit('/events/999999/edit')
        ->assertSee('404');
});

it('shows the edit form prefilled with the event data', function () {
    $this->actingAs($this->organizer);
    $categoryLabel = EventCategory::from($this->event->category)->label();
    $cityLabel = OntarioCity::from($this->event->city)->label();

    $page = visit("/events/{$this->event->id}/edit")
        ->assertPathIs("/events/{$this->event->id}/edit")
        ->assertValue('name', $this->event->name)
        ->assertValue('location', $this->event->location)
        ->assertValue('description', $this->event->description)
        ->assertSee($categoryLabel)
        ->assertSee($cityLabel)
        ->assertSee($this->event->stands()->first()->label)
        ->assertSee($this->event->stands()->first()->description)
        ->assertSee($this->event->stands()->first()->size)
        ->assertVisible('img[alt="Featured event image preview"]')
        ->assertVisible('img[alt="Event map image preview"]');

    expect($page->value('input[name="startDate"]'))->toBe($this->event->start_date);
    expect($page->value('input[name="endDate"]'))->toBe($this->event->end_date);

});

it('allows an organizer to update the event details', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;

    visit("/events/{$event->id}/edit")
        ->fill('name', 'Updated Festival')
        ->fill('location', 'Gage Park, Hamilton')
        ->fill('description', 'Updated description')
        ->click('@edit-event')
        ->assertPathIs("/events/{$event->id}/edit")
        ->assertSee('Event updated successfully.');

});

// it('allows an organizer to change the date of a single day event', function () {
//     $this->actingAs($this->organizer);
//     $event = $this->event;
//     $newDate = now()->format('n/j/Y');

//     visit("/events/{$event->id}/edit")
//         ->click('#startDate')
//         ->click('[data-day="'.$newDate.'"]')
//         ->click('@edit-event')
//         ->assertSee('Event updated successfully.');
// });

it('shows validation errors when required fields are cleared', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;

    visit("/events/{$event->id}/edit")
        ->fill('name', '')
        ->fill('location', '')
        ->click('@edit-event')
        ->assertPathIs("/events/{$event->id}/edit")
        ->assertSee('The name field is required.')
        ->assertSee('The location field is required.');
});

it('shows a validation error when the name is too long', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;

    visit("/events/{$event->id}/edit")
        ->fill('name', str_repeat('N', 256))
        ->click('@edit-event')
        ->assertSee('The name field must not be greater than 255 characters.');
});

// it('shows a validation error when the end date is before the start date', function () {

//     $this->actingAs($this->organizer);
//     $event = $this->event;

//     $startDate = now()->addDays(10)->format('n/j/Y');
//     $endDate = now()->addDays(5)->format('n/j/Y');

//     visit("/events/{$event->id}/edit")
//         ->click('#startDate')
//         ->click('[data-day="'.$startDate.'"]')
//         ->click('#endDate')
//         ->click('[data-day="'.$endDate.'"]')
//         ->click('@edit-event')
//         ->assertSee('The end date field must be a date after or equal to start date.');
// });

it('adds a new stand while keeping the existing one', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;

    $existingStand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

    visit("/events/{$event->id}/edit")
        ->fill('#standLabel', 'B2')
        ->fill('#standSize', '10 x 20 ft')
        ->fill('#standDescription', 'Large stand near the main stage')
        ->press('Add stand')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.')
        ->assertSee($existingStand->label)
        ->assertSee($existingStand->size);
});

it('updates an existing stand', function () {

    $this->actingAs($this->organizer);
    $event = $this->event;
    $stand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

    visit("/events/{$event->id}/edit")
        ->click('button[aria-label="Edit stand A1"]')
        ->fill('#standLabel', 'A2')
        ->fill('#standSize', '12 x 12 ft')
        ->press('Update stand')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.')
        ->assertSee('A2')
        ->assertSee('12 x 12 ft');
});

it('deletes a removed stand and keeps the others', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;
    $removedStand = $event->stands()->create(['label' => 'A1']);
    $keptStand = $event->stands()->create(['label' => 'B2']);

    visit("/events/{$event->id}/edit")
        ->click('button[aria-label="Delete stand A1"]')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.')
        ->assertDontSee($removedStand->label)
        ->assertSee($keptStand->label);
});

it('shows a validation error when a stand size is too long', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;
    $event->stands()->create(['label' => 'A1']);

    visit("/events/{$event->id}/edit")
        ->fill('#standLabel', 'B2')
        ->fill('#standSize', str_repeat('S', 101))
        ->press('Add stand')
        ->click('@edit-event')
        ->assertSee('The stand size field must not be greater than 100 characters.');

});

it('does not allow adding a stand without a label', function () {
    $this->actingAs($this->organizer);
    $event = $this->event;

    visit("/events/{$event->id}/edit")
        ->fill('#standSize', '10 x 10 ft')
        ->assertDisabled('button:has-text("Add stand")')
        ->assertDontSee('10 x 10 ft');
});
