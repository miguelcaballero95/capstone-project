<?php

use App\Models\User;

beforeEach(function () {
    $this->organizer = User::factory()->organizer()->create();
    $this->stand = createCompleteEventTest($this->organizer)->stands->first();
    $this->application = User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'I would like this stand.',
    ]);
    $this->other = User::factory()->vendor()->create()->applications()->create([
        'stand_id' => $this->stand->id,
        'message' => 'Me too.',
    ]);
    $this->actingAs($this->organizer);
});

it('approves after confirming and warns about the other applications', function () {
    visit("/dashboard/applications/{$this->application->id}")
        ->click('@approve-button')
        ->assertSee('1 other pending application for this stand will be rejected.')
        ->assertSee("This can't be undone.")
        ->click('@confirm-decision-button')
        ->assertSee('Application approved successfully.')
        ->assertDontSee('Decision')
        ->assertNoJavaScriptErrors();

    expect($this->application->refresh()->status)->toBe('approved')
        ->and($this->other->refresh()->status)->toBe('rejected');
});

it('rejects after confirming', function () {
    visit("/dashboard/applications/{$this->application->id}")
        ->click('@reject-button')
        ->click('@confirm-decision-button')
        ->assertSee('Application rejected successfully.')
        ->assertNoJavaScriptErrors();

    expect($this->application->refresh()->status)->toBe('rejected');
});

it('changes nothing when the confirmation is cancelled', function () {
    visit("/dashboard/applications/{$this->application->id}")
        ->click('@approve-button')
        ->click('@cancel-decision-button')
        ->assertDontSee("This can't be undone.")
        ->assertNoJavaScriptErrors();

    expect($this->application->refresh()->status)->toBe('pending');
});

it('does not offer approval for a taken stand', function () {
    $this->other->update(['status' => 'approved']);

    visit("/dashboard/applications/{$this->application->id}")
        ->assertSee("{$this->stand->label} already has an approved vendor.")
        ->assertMissing('@approve-button')
        ->assertPresent('@reject-button')
        ->assertNoJavaScriptErrors();
});
