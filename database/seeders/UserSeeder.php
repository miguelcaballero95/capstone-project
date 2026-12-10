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
            'first_name' => 'Sarah',
            'last_name' => 'Mitchell',
            'email' => 'organizer1@example.com',
            'password' => 'Password!1',
            'business_name' => 'Golden Horseshoe Markets',
            'description' => 'We run seasonal craft, food and lifestyle markets across Southern Ontario.',
        ]);

        User::factory()->organizer()->create([
            'first_name' => 'Daniel',
            'last_name' => 'Okafor',
            'email' => 'organizer2@example.com',
            'password' => 'Password!1',
            'business_name' => 'Northern Lights Events',
            'description' => 'Community-focused festivals and pop-up markets in Eastern and Central Ontario.',
        ]);

        User::factory()->vendor()->create([
            'first_name' => 'Emma',
            'last_name' => 'Tremblay',
            'email' => 'vendor1@example.com',
            'password' => 'Password!1',
            'business_name' => 'Hearth & Wick Candle Co.',
            'description' => 'Small-batch soy candles and home fragrance, hand-poured in Dundas, Ontario.',
        ]);

        User::factory()->vendor()->create([
            'first_name' => 'Marcus',
            'last_name' => 'Lee',
            'email' => 'vendor2@example.com',
            'password' => 'Password!1',
            'business_name' => 'Maple & Rye Bakehouse',
            'description' => 'Sourdough, pastries and preserves baked fresh with Ontario grains and fruit.',
        ]);
    }
}
