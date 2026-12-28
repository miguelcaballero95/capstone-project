<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('loads the user edit page', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/profile')
        ->assertSee('Profile')
        ->assertSee('Save changes');

});

it('redirects if the user is not logged in', function () {

    visit('/profile')
        ->assertPathIs('/login');

});

it('updates the user profile with all valid data', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/profile')
        ->fill('firstName', 'Jane')
        ->fill('lastName', 'Smith')
        ->fill('email', 'newrandom@example.com')
        ->fill('businessName', 'Smith Enterprises')
        ->fill('description', 'We sell handmade crafts and unique items.')
        ->press('Save changes')
        ->assertPathIs('/profile')
        ->assertSee('Profile updated successfully.');
});

it('shows validation errors when required fields are missing', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    visit('/profile')
        ->fill('firstName', '')
        ->fill('lastName', '')
        ->fill('email', '')
        ->fill('businessName', '')
        ->press('Save changes')
        ->assertSee('The first name field is required.')
        ->assertSee('The last name field is required.')
        ->assertSee('The email field is required.')
        ->assertSee('The business name field is required.');
});

it('shows validation error when email is already taken', function () {

    $user1 = User::factory()->vendor()->create(['email' => 'existing@example.com']);
    $user2 = User::factory()->vendor()->create();

    Auth::login($user2);

    visit('/profile')
        ->fill('email', $user1->email)
        ->press('Save changes')
        ->assertSee('The email has already been taken.');
});

it('saves the organizer profile from the dashboard', function () {
    $this->actingAs(User::factory()->organizer()->create());

    visit('/profile')
        ->assertPathIs('/dashboard/profile')
        ->fill('businessName', 'Jane Markets')
        ->press('Save changes')
        ->assertPathIs('/dashboard/profile')
        ->assertSee('Profile updated successfully.')
        ->assertNoJavaScriptErrors();
});
