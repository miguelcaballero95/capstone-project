<?php

use App\Models\User;

it('loads the register page', function () {
    visit('/register')
        ->assertSee('Create your account')
        ->assertPathIs('/register');
});

it('registers a new vendor user', function () {
    visit('/register')
        ->click('@role-vendor')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'Password123!')
        ->press('Create account')
        ->assertPathIs('/events');

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'business_name' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'role' => 'vendor',
    ]);
});

it('registers a new organizer user', function () {
    visit('/register')
        ->click('@role-organizer')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'Password123!')
        ->press('Create account')
        ->assertPathIs('/events');

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'business_name' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'role' => 'organizer',
    ]);
});

it('shows validation errors when required fields are missing', function () {
    visit('/register')
        ->click('@role-vendor')
        ->press('Create account')
        ->assertSee('The first name field is required.')
        ->assertSee('The last name field is required.')
        ->assertSee('The business name field is required.')
        ->assertSee('The email field is required.')
        ->assertSee('The password field is required.')
        ->assertPathIs('/register');

    $this->assertGuest();
});

it('shows validation errors when a password is less than 8 characters', function () {
    visit('/register')
        ->click('@role-vendor')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'pass')
        ->press('Create account')
        ->assertPathIs('/register')
        ->assertSee('The password field must be at least 8 characters.');

    $this->assertGuest();
});

it('shows validation errors when password does not contain one uppercase letter', function () {
    visit('/register')
        ->click('@role-vendor')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'password')
        ->press('Create account')
        ->assertPathIs('/register')
        ->assertSee('The password field must contain at least one uppercase and one lowercase letter.');

    $this->assertGuest();
});

it('shows validation errors when password does not contain one symbol', function () {
    visit('/register')
        ->click('@role-vendor')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'Password')
        ->press('Create account')
        ->assertPathIs('/register')
        ->assertSee('The password field must contain at least one symbol.');

    $this->assertGuest();
});

it('shows validation errors when password does not contain a number', function () {
    visit('/register')
        ->click('@role-vendor')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'Password!')
        ->press('Create account')
        ->assertPathIs('/register')
        ->assertSee('The password field must contain at least one number.');

    $this->assertGuest();
});

it('shows validation errors when email is already taken', function () {

    User::factory()->create([
        'email' => 'john.doe@example.com',
    ]);

    visit('/register')
        ->click('@role-vendor')
        ->fill('firstName', 'John')
        ->fill('lastName', 'Doe')
        ->fill('businessName', 'Doe Enterprises')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'Password123!')
        ->press('Create account')
        ->assertSee('The email has already been taken.')
        ->assertPathIs('/register');

    $this->assertGuest();
});

it('redirects to events page if user is already logged in', function () {

    $user = User::factory()->create();

    $this->actingAs($user);

    visit('/register')
        ->assertPathIs('/events');
});

it('redirects to login page when clicking on the login link', function () {
    visit('/register')
        ->click('Log in')
        ->assertPathIs('/login');
});
