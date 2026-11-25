<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Stand;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Seed the application's events.
     */
    public function run(): void
    {
        $this->seedEvents(User::where('email', 'organizer@example.com')->firstOrFail(), 3, 2);
        $this->seedEvents(User::where('email', 'organizer2@example.com')->firstOrFail(), 5, 0);
        $this->seedEvents(User::where('email', 'organizer3@example.com')->firstOrFail(), 3, 4);
    }

    private function seedEvents(User $organizer, int $upcomingCount, int $pastCount): void
    {
        for ($i = 0; $i < $upcomingCount; $i++) {
            $this->createEvent($organizer, true);
        }

        for ($i = 0; $i < $pastCount; $i++) {
            $this->createEvent($organizer, false);
        }
    }

    private function createEvent(User $organizer, bool $upcoming): void
    {
        $factory = Event::factory()->for($organizer);
        $factory = $upcoming ? $factory->upcoming() : $factory->past();
        $event = $factory->create();

        Stand::factory()
            ->count(5)
            ->for($event)
            ->create();
    }
}
