<?php

use App\Models\User;

it('creates an event with the required information', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/events', [
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'startDate' => '2026-07-18',
        'endDate' => '2026-07-18',
    ]);

    $response
        ->assertRedirect(route('events.index'))
        ->assertSessionHas('success', 'Event created successfully.');

    $this->assertDatabaseHas('events', [
        'user_id' => $user->id,
        'name' => 'Hamilton Summer Festival',
        'location' => 'Bayfront Park, Hamilton',
        'start_date' => '2026-07-18',
        'end_date' => '2026-07-18',
    ]);
});
