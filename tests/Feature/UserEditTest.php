<?php

use App\Models\User;

it('loads the user edit page', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    $this->get('/profile')
        ->assertStatus(200);

});

it('redirects if the user is not logged in', function () {

    $this->get('/profile')
        ->assertRedirect('/login');

});

it('updates user information with valid data', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    $this->patch('/profile', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'email' => 'john.doe@example.com',
        'businessName' => 'John Doe Inc.',
        'description' => 'We make handcrafted items.',
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
        'business_name' => 'John Doe Inc.',
        'description' => 'We make handcrafted items.',
    ]);

});

it('fails when required fields are missing', function () {

    $user = User::factory()->vendor()->create();
    $this->actingAs($user);

    $this->patch('/profile', [])
        ->assertSessionHasErrors([
            'firstName',
            'lastName',
            'email',
            'businessName',
        ]);

});

it('fails when email is already taken', function () {

    $user1 = User::factory()->vendor()->create(['email' => 'user1@example.com']);
    $user2 = User::factory()->vendor()->create(['email' => 'user2@example.com']);

    $this->actingAs($user2);

    $this->patch('/profile', [
        'firstName' => 'Jane',
        'lastName' => 'Smith',
        'email' => $user1->email,
        'businessName' => 'Jane Smith Inc.',
    ])->assertSessionHasErrors([
        'email' => 'The email has already been taken.',
    ]);

});

it('redirects organizers to their dashboard profile', function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->get('/profile')
        ->assertRedirect(route('dashboard.profile.edit'));
});

it('forbids organizers from updating through the vendor route', function () {
    $this->actingAs(User::factory()->organizer()->create())
        ->patch('/profile', [])
        ->assertForbidden();
});
