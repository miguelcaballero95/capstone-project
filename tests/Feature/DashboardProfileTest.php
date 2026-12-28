<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the dashboard profile page for organizers', function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->get(route('dashboard.profile.edit'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('dashboard/profile/edit'));
});

it('updates the organizer profile and stays in the dashboard', function () {
    $organizer = User::factory()->organizer()->create();

    $this->actingAs($organizer)
        ->patch(route('dashboard.profile.update'), [
            'firstName' => 'Jane',
            'lastName' => 'Smith',
            'email' => 'jane@example.com',
            'businessName' => 'Jane Markets',
        ])
        ->assertRedirect(route('dashboard.profile.edit'));

    expect($organizer->refresh()->business_name)->toBe('Jane Markets');
});

it('forbids vendors', function (string $method) {
    $this->actingAs(User::factory()->vendor()->create())
        ->{$method}('/dashboard/profile')
        ->assertForbidden();
})->with(['get', 'patch']);

it('redirects guests to login', function (string $method) {
    $this->{$method}('/dashboard/profile')
        ->assertRedirect(route('login'));
})->with(['get', 'patch']);
