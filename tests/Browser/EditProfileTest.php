<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('updates the user profile', function () {

    $user = User::factory()->create();
    Auth::login($user);

    visit('/profile')
        ->fill('firstName', 'Jane')
        ->fill('lastName', 'Smith')
        ->fill('email', 'newrandom@example.com')
        ->fill('businessName', 'Smith Enterprises')
        ->click('#category')
        ->click('[role="option"]:has-text("Arts & Crafts")')
        ->fill('description', 'We sell handmade crafts and unique items.')
        ->press('Save Changes')
        ->assertPathIs('/profile')
        ->assertSee('Profile updated successfully.');
});
