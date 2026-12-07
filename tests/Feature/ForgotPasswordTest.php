<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

it('loads the forgot password page', function () {
    $this->get('/forgot-password')
        ->assertStatus(200);
});

it('existing users can request a password reset link', function () {

    $user = User::factory()->create();

    $this->post('/forgot-password', [
        'email' => $user->email,
    ])->assertSessionHasNoErrors();

});

it('email is sent when a valid user requests a password reset', function () {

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

it('non-existing users cannot request a password reset link', function () {

    $this->post('/forgot-password', [
        'email' => 'nonexistent@example.com',
    ])->assertSessionHasErrors([
        'email',
    ]);

});
