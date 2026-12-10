<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Stand;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Seed the vendors' applications: 2 pending, 2 approved and 2 rejected each.
     */
    public function run(): void
    {
        // Stands of upcoming events, in creation order (8 per event, 56 per organizer).
        $stands = Stand::whereHas('event', fn ($query) => $query->where('start_date', '>', now()))
            ->orderBy('id')
            ->get();

        foreach ($this->applications() as $email => $applications) {
            $vendor = User::where('email', $email)->firstOrFail();

            foreach ($applications as [$standIndex, $status, $message]) {
                Application::create([
                    'user_id' => $vendor->id,
                    'stand_id' => $stands[$standIndex]->id,
                    'status' => $status,
                    'message' => $message,
                ]);
            }
        }
    }

    /**
     * Each entry is [index in the upcoming stands list, status, message].
     * The two vendors never share a stand, so their approved stands differ.
     *
     * @return array<string, list<array{int, string, string}>>
     */
    private function applications(): array
    {
        return [
            'vendor1@example.com' => [
                [8, 'approved', 'We hand-pour soy candles in Dundas and have sold at craft markets for four years. We would love the entrance showcase for our full winter collection, and we bring our own display shelving.'],
                [9, 'pending', 'Hearth & Wick would like the corner gallery to run a live candle-pouring demo. We bring our own table, heat-safe mats and a small wax melter, and we can display our full range on two sides.'],
                [35, 'approved', 'Our candles and diffusers are popular with home decor shoppers. We would like the candle and fragrance table, and we can provide our own signage and tester samples.'],
                [37, 'rejected', 'We are interested in the wall art and mirrors stand to show our larger candle sets in decorative glass jars alongside framed botanical prints from a partner artist.'],
                [64, 'pending', 'We attended your fair last year and sold out of holiday sets on day one. We would like a stand with good foot traffic and can bring a gift-wrapping table.'],
                [91, 'rejected', 'We would like the candle and fragrance table at the Markham expo. Our scents are made with essential oils and phthalate-free fragrance, and we have liability insurance.'],
            ],
            'vendor2@example.com' => [
                [0, 'approved', 'Maple & Rye bakes sourdough loaves, croissants and butter tarts using Ontario grains. We would like the corner truck bay for our mobile oven setup, and we hold a valid food handler certificate.'],
                [3, 'pending', 'We make small-batch jams and fruit preserves from Niagara peaches and Ontario berries. We can fit the preserves and sauces space and bring labelled ingredient lists.'],
                [48, 'rejected', 'We would like to join the community makers fair to sell sourdough starter kits and baking mixes. We can also run a short bread-scoring demo at the stand.'],
                [56, 'approved', 'We have baked for the Ottawa area for six years and sell maple pecan scones every spring. We would like the corner truck bay, and we can supply our own tent and power.'],
                [61, 'pending', 'Our bakehouse can offer a small dessert menu of tarts, cookies and loaves. We would like the dessert row stand, and we are able to bring a refrigerated display case.'],
                [108, 'rejected', 'We would like a table at the Hamilton family day to sell dog-friendly oat biscuits baked in our commercial kitchen, alongside our regular bread.'],
            ],
        ];
    }
}
