<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('loads the register page', function () {
    $this->get('/register')
        ->assertStatus(200);
});

it('redirects if the user is logged in', function () {

    $this->actingAs(User::factory()->create())
        ->get('/register')
        ->assertRedirect('/');
});

it('registers a new vendor user', function () {

    $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password123!',
    ])->assertRedirect('/events');

    $this->assertDatabaseHas('users', [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'business_name' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'role' => 'vendor',
    ]);

    $this->assertAuthenticated();

});

it('registers a new organizer user', function () {

    $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'organizer',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password123!',
    ])->assertRedirect('/dashboard/events');

    $this->assertDatabaseHas('users', [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'business_name' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'role' => 'organizer',
    ]);

    $this->assertAuthenticated();
});

it('password is hashed when registering a new user', function () {

    $user = User::factory()->create([
        'password' => 'Password123!',
    ]);

    expect($user->password)->not->toBe('Password123!');
    expect(Hash::check('Password123!', $user->password))->toBeTrue();
});

it('fails when required fields are missing', function () {

    $response = $this->post('/register', []);

    $response->assertSessionHasErrors([
        'firstName',
        'lastName',
        'role',
        'businessName',
        'email',
        'password',
    ]);

    $this->assertGuest();
});

it('fails when a password is less than 8 characters', function () {

    $response = $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'pass',
    ]);

    $response->assertSessionHasErrors([
        'password',
    ]);

    $this->assertGuest();
});

it('fails when a password does not contain a number', function () {

    $response = $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password!',
    ]);

    $response->assertSessionHasErrors([
        'password',
    ]);

    $this->assertGuest();
});

it('fails when a password does not contain an uppercase letter', function () {

    $response = $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'password1!',
    ]);

    $response->assertSessionHasErrors([
        'password',
    ]);

    $this->assertGuest();
});

it('fails when a password does not contain a special character', function () {

    $response = $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password1',
    ]);

    $response->assertSessionHasErrors([
        'password',
    ]);

    $this->assertGuest();
});

it('fails when an email is already taken', function () {

    User::factory()->create([
        'email' => 'john.doe@example.com',
    ]);

    $response = $this->post('/register', [
        'firstName' => 'Jane',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password123!',
    ]);

    $response->assertSessionHasErrors([
        'email',
    ]);

    $this->assertGuest();
});

it('fails when an email is not valid', function () {

    $response = $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'vendor',
        'businessName' => 'Doe Enterprises',
        'email' => 'not-an-email',
        'password' => 'Password123!',
    ]);

    $response->assertSessionHasErrors([
        'email',
    ]);

    $this->assertGuest();
});

it('fails when a role is not valid', function () {

    $response = $this->post('/register', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'role' => 'admin',
        'businessName' => 'Doe Enterprises',
        'email' => 'john.doe@example.com',
        'password' => 'Password123!',
    ]);

    $response->assertSessionHasErrors([
        'role',
    ]);

    $this->assertGuest();
});
