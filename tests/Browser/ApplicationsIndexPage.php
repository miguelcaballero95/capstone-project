<?php

use App\Models\User;

it('loads the applications page', function () {

    $this->actingAs(User::factory()->create());
    visit('/applications')
        ->assertSee('Applications')
        ->assertPathIs('/applications');
});

it('redirects to login if not logged in', function () {
    visit('/applications')
        ->assertPathIs('/login');
});
