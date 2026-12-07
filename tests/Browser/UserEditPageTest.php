<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('loads the user edit page', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    visit('/profile')
        ->assertSee('Edit Profile')
        ->assertSee('Save Changes');

});
it('updates the user profile', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    visit('/profile')
        ->fill('firstName', 'Jane')
        ->fill('lastName', 'Smith')
        ->fill('email', 'newrandom@example.com')
        ->fill('businessName', 'Smith Enterprises')
        ->fill('description', 'We sell handmade crafts and unique items.')
        ->press('Save Changes')
        ->assertPathIs('/profile')
        ->assertSee('Profile updated successfully.');
});

it('shows validation errors when required fields are missing', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    visit('/profile')
        ->fill('firstName', '')
        ->fill('lastName', '')
        ->fill('email', '')
        ->fill('businessName', '')
        ->press('Save Changes')
        ->assertSee('The first name field is required.')
        ->assertSee('The last name field is required.')
        ->assertSee('The email field is required.')
        ->assertSee('The business name field is required.');
});

it('shows validation error when email is already taken', function () {

    $user1 = User::factory()->create(['email' => 'existing@example.com']);
    $user2 = User::factory()->create();

    Auth::login($user2);

    visit('/profile')
        ->fill('email', 'existing@example.com')
        ->press('Save Changes')
        ->assertSee('The email has already been taken.');
});
