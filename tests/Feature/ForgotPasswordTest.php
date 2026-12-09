<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

it('loads the forgot password page', function () {
    $this->get('/forgot-password')
        ->assertStatus(200);
});

it('redirects if the user is already logged in', function () {

    $user = User::factory()->create();

    $this->actingAs($user);
    $this->get('/forgot-password')
        ->assertRedirect('/');
});

it('sends an email when a valid user requests a password reset', function () {

    Notification::fake();
    $user = User::factory()->create();

    $this->post('/forgot-password', [
        'email' => $user->email,
    ])->assertSessionHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
        $this->get("/reset-password/{$notification->token}")->assertOk();

        return true;
    });
});

it('fails when a non-existing user requests a password reset', function () {

    $this->post('/forgot-password', [
        'email' => 'nonexistent@example.com',
    ])->assertSessionHasErrors([
        'email',
    ]);

});
