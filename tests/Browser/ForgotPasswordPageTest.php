<?php

use App\Models\User;

it('loads the forgot password page', function () {

    visit('/forgot-password')
        ->assertSee('Reset your password');

});

it('redirects if the user is already logged in', function () {

    $user = User::factory()->create();

    $this->actingAs($user);
    visit('/forgot-password')
        ->assertPathIs('/events');
});

it('non-existent users cannot request a password reset link', function () {

    visit('/forgot-password')
        ->fill('email', 'nonexistent@example.com')
        ->press('Send reset link')
        ->assertPathIs('/forgot-password')
        ->assertSee("We can't find a user with that email address.");

});

it('existing users can request a password reset link', function () {

    $user = User::factory()->create();

    visit('/forgot-password')
        ->fill('email', $user->email)
        ->press('Send reset link')
        ->assertPathIs('/forgot-password')
        ->assertSee('Check your email');

});

it('redirects to login page when clicking the log in link', function () {

    visit('/forgot-password')
        ->click('Back to log in')
        ->assertPathIs('/login');
});
