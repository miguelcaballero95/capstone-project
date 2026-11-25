<?php

namespace Database\Factories;

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('+1 day', '+3 months');
        $endDate = (clone $startDate)->modify('+'.fake()->numberBetween(0, 3).' days');

        return [
            'user_id' => User::factory(),
            'name' => fake()->sentence(3),
            'location' => fake()->streetAddress(),
            'city' => fake()->randomElement(OntarioCity::cases())->value,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'category' => fake()->randomElement(EventCategory::cases())->value,
            'description' => fake()->paragraph(),
            'image_path' => null,
            'map_path' => null,
        ];
    }

    public function upcoming(): static
    {
        return $this->state(function (array $attributes): array {
            $startDate = fake()->dateTimeBetween('+1 day', '+3 months');
            $endDate = (clone $startDate)->modify('+'.fake()->numberBetween(0, 3).' days');

            return [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ];
        });
    }

    public function past(): static
    {
        return $this->state(function (array $attributes): array {
            $startDate = fake()->dateTimeBetween('-6 months', '-7 days');
            $endDate = (clone $startDate)->modify('+'.fake()->numberBetween(0, 3).' days');

            return [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ];
        });
    }
}
