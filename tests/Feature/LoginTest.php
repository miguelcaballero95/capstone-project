<?php

use App\Models\User;

it('loads the login page', function () {
    $this->get('/login')
        ->assertStatus(200);
});

it('redirects if the user is logged in', function () {

    $this->actingAs(User::factory()->create())
        ->get('/login')
        ->assertRedirect('/');
});

it('logs in a user with valid credentials', function () {

    $user = User::factory()->create([
        'password' => 'Password123!',
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'Password123!',
    ]);

    $this->assertAuthenticatedAs($user);
});

it('fails when required fields are missing', function () {

    $response = $this->post('/login', []);

    $response->assertSessionHasErrors([
        'email',
        'password',
    ]);

    $this->assertGuest();
});

it('fails with invalid credentials', function () {

    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'WrongPassword!',
    ]);

    $response->assertSessionHasErrors([
        'email',
    ]);

    $this->assertGuest();
});

it('fails when the user does not exist', function () {

    $response = $this->post('/login', [
        'email' => 'nonexistent@example.com',
        'password' => 'Password123!',
    ]);

    $response->assertSessionHasErrors([
        'email',
    ]);

    $this->assertGuest();
});
