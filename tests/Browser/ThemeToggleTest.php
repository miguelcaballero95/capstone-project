<?php

use App\Models\User;

it('switches the theme from the profile menu and remembers it', function () {
    $this->actingAs(User::factory()->organizer()->create());

    $page = visit('/events')
        ->click('@profile-menu-trigger')
        ->click('@theme-dark')
        ->assertScript("document.documentElement.classList.contains('dark')", true);

    $page->navigate('/events')
        ->assertScript("document.documentElement.classList.contains('dark')", true)
        ->click('@profile-menu-trigger')
        ->click('@theme-light')
        ->assertScript("document.documentElement.classList.contains('dark')", false);
});
