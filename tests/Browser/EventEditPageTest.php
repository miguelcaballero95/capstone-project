<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;

it('loads the edit event page for the organizer', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}/edit")
        ->assertPathIs("/dashboard/events/{$event->id}/edit")
        ->assertSee('Edit event')
        ->assertNoJavaScriptErrors();
});

it('forbids a vendor to edit an event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs(User::factory()->vendor()->create());

    visit("/dashboard/events/{$event->id}/edit")
        ->assertSee('403');
});

it('forbids an organizer from editing another organizer event', function () {
    $organizer = User::factory()->organizer()->create();
    createCompleteEventTest($organizer);
    $organizer2 = User::factory()->organizer()->create();
    $event2 = createCompleteEventTest($organizer2);

    $this->actingAs($organizer);

    visit("/dashboard/events/{$event2->id}/edit")
        ->assertSee('403');
});

it('redirects guests to the login page', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    visit("/dashboard/events/{$event->id}/edit")
        ->assertPathIs('/login');
});

it('shows a 404 for an event that does not exist', function () {
    $organizer = User::factory()->organizer()->create();
    createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    visit('/dashboard/events/999999/edit')
        ->assertSee('404');
});

it('shows the edit form prefilled with the event data', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    $categoryLabel = EventCategory::from($event->category)->label();
    $cityLabel = OntarioCity::from($event->city)->label();

    $page = visit("/dashboard/events/{$event->id}/edit")
        ->assertPathIs("/dashboard/events/{$event->id}/edit")
        ->assertValue('name', $event->name)
        ->assertValue('location', $event->location)
        ->assertValue('description', $event->description)
        ->assertSee($categoryLabel)
        ->assertSee($cityLabel)
        ->assertSee($event->stands()->first()->label)
        ->assertSee($event->stands()->first()->description)
        ->assertSee($event->stands()->first()->size)
        ->assertVisible('img[alt="Featured event image preview"]')
        ->assertVisible('img[alt="Event map image preview"]');

    expect($page->value('input[name="startDate"]'))->toBe($event->start_date);
    expect($page->value('input[name="endDate"]'))->toBe($event->end_date);

});

it('allows an organizer to update the event details', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}/edit")
        ->fill('name', 'Updated Festival')
        ->fill('location', 'Gage Park, Hamilton')
        ->fill('description', 'Updated description')
        ->click('@edit-event')
        ->assertPathIs("/dashboard/events/{$event->id}/edit")
        ->assertSee('Event updated successfully.');

});

it('allows an organizer to change the date of a single day event', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    // The event is created with random dates, so we need to set it to the current month and the calendar component will work
    $event->update(['start_date' => now()->addDays(5)->format('Y-m-d'), 'end_date' => now()->addDays(5)->format('Y-m-d')]);

    $newDate = now()->format('n/j/Y');

    visit("/dashboard/events/{$event->id}/edit")
        ->click('#startDate')
        ->click("[data-day=\"{$newDate}\"]")
        ->click('#startDate')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.');
});

it('shows validation errors when required fields are cleared', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}/edit")
        ->fill('name', '')
        ->fill('location', '')
        ->click('@edit-event')
        ->assertPathIs("/dashboard/events/{$event->id}/edit")
        ->assertSee('The name field is required.')
        ->assertSee('The location field is required.');
});

it('shows a validation error when the name is too long', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}/edit")
        ->fill('name', str_repeat('N', 256))
        ->click('@edit-event')
        ->assertSee('The name field must not be greater than 255 characters.');
});

it('shows a validation error when the end date is before the start date', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);
    $event->update(['start_date' => now()->addDays(5)->format('Y-m-d'), 'end_date' => now()->addDays(10)->format('Y-m-d')]);

    $endDate = now()->addDays(1)->format('n/j/Y');

    visit("/dashboard/events/{$event->id}/edit")
        ->click('#endDate')
        ->click("[data-day=\"{$endDate}\"]")
        ->click('@edit-event')
        ->assertSee('The end date field must be a date after or equal to start date.');
});

it('adds a new stand while keeping the existing one', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    $existingStand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

    visit("/dashboard/events/{$event->id}/edit")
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
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    $stand = $event->stands()->create(['label' => 'A1', 'size' => '10 x 10 ft']);

    visit("/dashboard/events/{$event->id}/edit")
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
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    $removedStand = $event->stands()->create(['label' => 'A1']);
    $keptStand = $event->stands()->create(['label' => 'B2']);

    visit("/dashboard/events/{$event->id}/edit")
        ->click('button[aria-label="Delete stand A1"]')
        ->click('@edit-event')
        ->assertSee('Event updated successfully.')
        ->assertDontSee($removedStand->label)
        ->assertSee($keptStand->label);
});

it('shows a validation error when a stand size is too long', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    $event->stands()->create(['label' => 'A1']);

    visit("/dashboard/events/{$event->id}/edit")
        ->fill('#standLabel', 'B2')
        ->fill('#standSize', str_repeat('S', 101))
        ->press('Add stand')
        ->click('@edit-event')
        ->assertSee('The stand size field must not be greater than 100 characters.');

});

it('does not allow adding a stand without a label', function () {
    $organizer = User::factory()->organizer()->create();
    $event = createCompleteEventTest($organizer);
    $this->actingAs($organizer);

    visit("/dashboard/events/{$event->id}/edit")
        ->fill('#standSize', '10 x 10 ft')
        ->assertDisabled('button:has-text("Add stand")')
        ->assertDontSee('10 x 10 ft');
});
