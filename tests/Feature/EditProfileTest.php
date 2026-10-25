<?php

use App\Models\User;

it('can edit profile', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    $this->patch('/profile', [
        'firstName' => 'John',
        'lastName' => 'Doe',
        'email' => 'john.doe@example.com',
        'businessName' => 'John Doe Inc.',
        'category' => 'crafts',
        'description' => 'We make handcrafted items.',
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
        'business_name' => 'John Doe Inc.',
        'category' => 'crafts',
        'description' => 'We make handcrafted items.',
    ]);

});

it('shows validation errors when required fields are missing', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    $this->patch('/profile', [])
        ->assertSessionHasErrors([
            'firstName',
            'lastName',
            'email',
            'businessName',
        ]);

});

it('shows validation error when email is already taken', function () {

    $user1 = User::factory()->create(['email' => 'user1@example.com']);
    $user2 = User::factory()->create(['email' => 'user2@example.com']);

    $this->actingAs($user2);

    $this->patch('/profile', [
        'firstName' => 'Jane',
        'lastName' => 'Smith',
        'email' => $user1->email,
        'businessName' => 'Jane Smith Inc.',
    ])
        ->assertSessionHasErrors([
            'email' => 'The email has already been taken.',
        ]);

});
