<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Stand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stand>
 */
class StandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'label' => fake()->bothify('Stand ##'),
            'size' => fake()->randomElement(['10x10 ft', '10x20 ft', '20x20 ft']),
            'description' => fake()->sentence(),
        ];
    }
}
