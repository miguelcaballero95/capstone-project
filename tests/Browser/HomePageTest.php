<?php

use App\Models\User;

it('loads the home page', function () {
    visit('/')
        ->assertSee('StallSpot')
        ->assertSee('Create an account')
        ->assertPathIs('/');
});

it('navigates to the login page', function () {
    visit('/')
        ->click('@header-login-link')
        ->assertPathIs('/login');
});

it('navigates to the register page', function () {
    visit('/')
        ->click('@header-register-link')
        ->assertPathIs('/register');

    visit('/')
        ->click('@hero-register-link')
        ->assertPathIs('/register');

    visit('/')
        ->click('@cta-register-link')
        ->assertPathIs('/register');
});

it('redirects to events page if user is logged in', function () {

    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/')
        ->assertPathIs('/events');
});
