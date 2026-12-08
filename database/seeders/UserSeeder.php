<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->organizer()->create([
            'email' => 'organizer@example.com',
            'password' => 'Password!1',
        ]);

        User::factory()->organizer()->create([
            'email' => 'organizer2@example.com',
            'password' => 'Password!1',
        ]);

        User::factory()->organizer()->create([
            'email' => 'organizer3@example.com',
            'password' => 'Password!1',
        ]);

        User::factory()->vendor()->create([
            'email' => 'vendor@example.com',
            'password' => 'Password!1',
        ]);

        User::factory()->vendor()->create([
            'email' => 'vendor2@example.com',
            'password' => 'Password!1',
        ]);
    }
}
