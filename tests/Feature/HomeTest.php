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

it('loads the home page for logged in users', function () {
    $this->actingAs(User::factory()->vendor()->create())
        ->get('/')
        ->assertOk();
});
