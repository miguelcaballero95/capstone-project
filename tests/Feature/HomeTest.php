<?php

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;
use Inertia\Testing\AssertableInertia as Assert;

it('loads the home page', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('home/index')
            ->has('categories', count(EventCategory::cases()))
            ->has('cities', count(OntarioCity::cases()))
        );
});

it('redirects to events page if user is logged in', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->get('/')
        ->assertRedirect('/events');
});
