<?php

use App\Models\User;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->stand = createCompleteEventTest($this->organizer)->stands->first();
    $this->application = User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'I would like this stand.',
    ]);
    $this->actingAs($this->organizer);
});

it('lists applications and opens one', function () {
    visit('/dashboard/applications')
        ->assertSee($this->application->user->business_name)
        ->assertSee($this->stand->label)
        ->assertSee('Pending')
        ->click('@application-link')
        ->assertPathIs("/dashboard/applications/{$this->application->id}")
        ->assertNoJavaScriptErrors();
});

it('filters by status', function () {
    visit('/dashboard/applications')
        ->click('@status-filter-approved')
        ->assertSee('No approved applications.')
        ->click('@status-filter-pending')
        ->assertSee($this->application->user->business_name)
        ->assertNoJavaScriptErrors();
});

it('clears the stand filter', function () {
    visit("/dashboard/applications?stand={$this->stand->id}")
        ->assertSee("Showing applications for {$this->stand->label}")
        ->click('@clear-stand-filter')
        ->assertDontSee('Showing applications for')
        ->assertNoJavaScriptErrors();
});

it('tells an organizer without applications where they will appear', function () {
    $this->actingAs(User::factory()->organizer()->create());

    visit('/dashboard/applications')
        ->assertSee('No applications yet. They appear here when vendors apply for your stands.')
        ->assertNoJavaScriptErrors();
});
