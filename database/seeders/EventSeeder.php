<?php

namespace Database\Seeders;

use App\EventCategory;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Seed the application's events and their stands.
     *
     * Each organizer gets 7 upcoming events with 8 stands, 1 upcoming event
     * without stands and 2 past events. Images are intentionally left empty.
     */
    public function run(): void
    {
        $stands = $this->stands();

        foreach ($this->events() as $email => $events) {
            $organizer = User::where('email', $email)->firstOrFail();

            foreach ($events as $data) {
                $start = now()->addDays($data['offset'])->startOfDay();

                $event = $organizer->events()->create([
                    'name' => $data['name'],
                    'location' => $data['location'],
                    'city' => $data['city'],
                    'category' => $data['category'],
                    'description' => $data['description'],
                    'start_date' => $start->toDateString(),
                    'end_date' => $start->copy()->addDays($data['days'])->toDateString(),
                ]);

                if ($data['stands']) {
                    $event->stands()->createMany($stands[$data['category']]);
                }
            }
        }
    }

    /**
     * @return array<string, list<array{name: string, location: string, city: string, category: string, description: string, offset: int, days: int, stands: bool}>>
     */
    private function events(): array
    {
        return [
            'organizer1@example.com' => [
                [
                    'name' => 'Toronto Street Food Festival',
                    'location' => '100 Queen\'s Quay W',
                    'city' => OntarioCity::TORONTO->value,
                    'category' => EventCategory::FOOD_BEVERAGE->value,
                    'description' => 'Three days of food trucks, craft beverages and live cooking demos on the Toronto waterfront. Vendors serve to an expected 15,000 visitors, with covered seating and a dedicated beverage garden.',
                    'offset' => 14, 'days' => 2, 'stands' => true,
                ],
                [
                    'name' => 'Hamilton Winter Artisan Market',
                    'location' => '55 York Blvd',
                    'city' => OntarioCity::HAMILTON->value,
                    'category' => EventCategory::ARTS_CRAFTS->value,
                    'description' => 'A juried indoor market featuring local ceramicists, printmakers, woodworkers and jewellers. Held in the heated convention hall, with early-bird shopping on opening night.',
                    'offset' => 28, 'days' => 1, 'stands' => true,
                ],
                [
                    'name' => 'Kitchener Live Music & Makers Night',
                    'location' => '200 King St W',
                    'city' => OntarioCity::KITCHENER->value,
                    'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
                    'description' => 'An evening block party with three stages of local bands, buskers and street performers. Merchandise, instrument and record vendors line the main square.',
                    'offset' => 42, 'days' => 0, 'stands' => true,
                ],
                [
                    'name' => 'Oakville Spring Fashion Pop-Up',
                    'location' => '120 Lakeshore Rd E',
                    'city' => OntarioCity::OAKVILLE->value,
                    'category' => EventCategory::CLOTHING_ACCESSORIES->value,
                    'description' => 'Independent clothing designers, thrift curators and accessory makers set up along the Oakville harbour. Includes a runway show on Saturday afternoon.',
                    'offset' => 56, 'days' => 1, 'stands' => true,
                ],
                [
                    'name' => 'Burlington Home & Garden Show',
                    'location' => '1015 Brant St',
                    'city' => OntarioCity::BURLINGTON->value,
                    'category' => EventCategory::HOME_DECOR->value,
                    'description' => 'A weekend showcase of home decor, furniture, candles, planters and garden accessories. Homeowners attend to meet makers and order custom pieces.',
                    'offset' => 70, 'days' => 2, 'stands' => true,
                ],
                [
                    'name' => 'Mississauga Wellness & Beauty Expo',
                    'location' => '75 Central Pkwy W',
                    'city' => OntarioCity::MISSISSAUGA->value,
                    'category' => EventCategory::HEALTH_BEAUTY->value,
                    'description' => 'Natural skincare, spa products, fitness brands and wellness practitioners under one roof. Includes free workshops on skincare, nutrition and mindfulness.',
                    'offset' => 84, 'days' => 1, 'stands' => true,
                ],
                [
                    'name' => 'Waterloo Community Makers Fair',
                    'location' => '50 Erb St W',
                    'city' => OntarioCity::WATERLOO->value,
                    'category' => EventCategory::OTHER->value,
                    'description' => 'A family-friendly fair where local startups, hobbyists, toy makers and community groups show what they build. A good fit for vendors with unique or hard-to-categorize products.',
                    'offset' => 98, 'days' => 1, 'stands' => true,
                ],
                [
                    'name' => 'Niagara Falls Harvest Wine & Cheese Weekend',
                    'location' => '6650 Niagara Pkwy',
                    'city' => OntarioCity::NIAGARA_FALLS->value,
                    'category' => EventCategory::FOOD_BEVERAGE->value,
                    'description' => 'A tasting weekend pairing Niagara wineries with Ontario cheesemakers and bakers. Stand layout is still being finalized.',
                    'offset' => 112, 'days' => 2, 'stands' => false,
                ],
                [
                    'name' => 'London Farmers\' Night Market',
                    'location' => '600 Dundas St',
                    'city' => OntarioCity::LONDON->value,
                    'category' => EventCategory::FOOD_BEVERAGE->value,
                    'description' => 'Evening market with local farmers, bakers and preserve makers, held under string lights in Covent Garden Market square.',
                    'offset' => -21, 'days' => 0, 'stands' => false,
                ],
                [
                    'name' => 'Windsor Riverfront Craft Weekend',
                    'location' => '1 Riverside Dr W',
                    'city' => OntarioCity::WINDSOR->value,
                    'category' => EventCategory::ARTS_CRAFTS->value,
                    'description' => 'Two-day outdoor craft show along the Detroit River featuring painters, potters and textile artists from across Southwestern Ontario.',
                    'offset' => -75, 'days' => 1, 'stands' => false,
                ],
            ],
            'organizer2@example.com' => [
                [
                    'name' => 'Ottawa Maple & Market Festival',
                    'location' => '1 Rideau St',
                    'city' => OntarioCity::OTTAWA->value,
                    'category' => EventCategory::FOOD_BEVERAGE->value,
                    'description' => 'A celebration of Ontario maple season with sugar shack treats, pancake breakfasts and artisan food vendors in the ByWard Market district.',
                    'offset' => 10, 'days' => 2, 'stands' => true,
                ],
                [
                    'name' => 'Ottawa Holiday Craft Fair',
                    'location' => '1015 Bank St',
                    'city' => OntarioCity::OTTAWA->value,
                    'category' => EventCategory::ARTS_CRAFTS->value,
                    'description' => 'A long-running holiday fair with handmade gifts, ornaments, knitwear and paper goods. Draws gift shoppers from across the National Capital Region.',
                    'offset' => 25, 'days' => 2, 'stands' => true,
                ],
                [
                    'name' => 'Brampton Summer Concert & Vendor Row',
                    'location' => '1 Theatre Ln',
                    'city' => OntarioCity::BRAMPTON->value,
                    'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
                    'description' => 'Free outdoor concert series in Garden Square with a vendor row selling band merchandise, vinyl and instruments between sets.',
                    'offset' => 39, 'days' => 0, 'stands' => true,
                ],
                [
                    'name' => 'Vaughan Vintage Clothing Market',
                    'location' => '9350 Jane St',
                    'city' => OntarioCity::VAUGHAN->value,
                    'category' => EventCategory::CLOTHING_ACCESSORIES->value,
                    'description' => 'Vintage clothing dealers, leather goods makers and independent jewellery brands gather in one hall. Includes a tailoring and repair corner.',
                    'offset' => 53, 'days' => 1, 'stands' => true,
                ],
                [
                    'name' => 'Markham Modern Home Expo',
                    'location' => '3 Convention Dr',
                    'city' => OntarioCity::MARKHAM->value,
                    'category' => EventCategory::HOME_DECOR->value,
                    'description' => 'Interior designers, furniture makers and decor brands meet homeowners planning renovations. Includes a live styling stage.',
                    'offset' => 67, 'days' => 2, 'stands' => true,
                ],
                [
                    'name' => 'Ottawa Spa & Self-Care Fair',
                    'location' => '200 Elgin St',
                    'city' => OntarioCity::OTTAWA->value,
                    'category' => EventCategory::HEALTH_BEAUTY->value,
                    'description' => 'A weekend of skincare, aromatherapy, massage and wellness products, with sample sessions and product demos for attendees.',
                    'offset' => 81, 'days' => 1, 'stands' => true,
                ],
                [
                    'name' => 'Hamilton Pet & Family Day',
                    'location' => '2 Bayfront Park Rd',
                    'city' => OntarioCity::HAMILTON->value,
                    'category' => EventCategory::OTHER->value,
                    'description' => 'A community day for families and pet owners with pet product makers, local rescues, kids\' activity vendors and educational booths.',
                    'offset' => 95, 'days' => 0, 'stands' => true,
                ],
                [
                    'name' => 'Mississauga Fall Foodie Weekend',
                    'location' => '300 City Centre Dr',
                    'city' => OntarioCity::MISSISSAUGA->value,
                    'category' => EventCategory::FOOD_BEVERAGE->value,
                    'description' => 'Autumn food festival with chefs, bakers and craft brewers. Stand assignments will be announced once the site plan is approved.',
                    'offset' => 110, 'days' => 2, 'stands' => false,
                ],
                [
                    'name' => 'Toronto Fall Makers Market',
                    'location' => '250 Adelaide St W',
                    'city' => OntarioCity::TORONTO->value,
                    'category' => EventCategory::ARTS_CRAFTS->value,
                    'description' => 'Indoor autumn market featuring more than 60 Ontario makers across ceramics, textiles, jewellery and prints.',
                    'offset' => -30, 'days' => 1, 'stands' => false,
                ],
                [
                    'name' => 'Oakville Summer Music Nights',
                    'location' => '1 Navy St',
                    'city' => OntarioCity::OAKVILLE->value,
                    'category' => EventCategory::MUSIC_ENTERTAINMENT->value,
                    'description' => 'A Friday evening concert series at the harbour with local musicians and a small row of food and merchandise vendors.',
                    'offset' => -90, 'days' => 0, 'stands' => false,
                ],
            ],
        ];
    }

    /**
     * Eight stands per event category.
     *
     * @return array<string, list<array{label: string, size: string, description: string}>>
     */
    private function stands(): array
    {
        return [
            EventCategory::FOOD_BEVERAGE->value => [
                ['label' => 'F1 - Corner Truck Bay', 'size' => '20x20 ft', 'description' => 'Corner bay with room for a full-size food truck and a serving queue on two sides.'],
                ['label' => 'F2 - Main Aisle Truck Bay', 'size' => '20x20 ft', 'description' => 'Food truck bay on the busiest aisle, with a 20 amp power hookup.'],
                ['label' => 'F3 - Bakery Table', 'size' => '10x10 ft', 'description' => 'Covered tent space suited to baked goods, with two 6 ft tables included.'],
                ['label' => 'F4 - Preserves & Sauces', 'size' => '10x10 ft', 'description' => 'Tent space near the entrance for jams, hot sauces and shelf-stable goods.'],
                ['label' => 'F5 - Beverage Garden Stand', 'size' => '10x20 ft', 'description' => 'Stand inside the beverage garden for coffee, cider, beer or wine. Water access nearby.'],
                ['label' => 'F6 - Dessert Row 1', 'size' => '10x10 ft', 'description' => 'Tent on dessert row beside the seating area, with power for a small fridge.'],
                ['label' => 'F7 - Dessert Row 2', 'size' => '10x10 ft', 'description' => 'Tent on dessert row, next to the family seating section.'],
                ['label' => 'F8 - Grill Pit', 'size' => '10x20 ft', 'description' => 'Open-air space for grilling and BBQ, with fire extinguisher station and ventilation clearance.'],
            ],
            EventCategory::ARTS_CRAFTS->value => [
                ['label' => 'A1 - Entrance Showcase', 'size' => '10x10 ft', 'description' => 'First stand visitors see, with wall space for framed art and prints.'],
                ['label' => 'A2 - Corner Gallery', 'size' => '10x20 ft', 'description' => 'Two-sided corner space with room for large displays and a demo table.'],
                ['label' => 'A3 - Ceramics Row 1', 'size' => '10x10 ft', 'description' => 'Sturdy tables and a floor mat, suited to pottery and heavy items.'],
                ['label' => 'A4 - Ceramics Row 2', 'size' => '10x10 ft', 'description' => 'Next to A3, with the same table setup and good lighting.'],
                ['label' => 'A5 - Jewellery Counter', 'size' => '10x10 ft', 'description' => 'Display counter with lockable case space, suited to jewellery and small items.'],
                ['label' => 'A6 - Textiles Wall', 'size' => '10x10 ft', 'description' => 'Wall-backed space for hanging textiles, quilts and knitwear.'],
                ['label' => 'A7 - Print & Paper Table', 'size' => '10x10 ft', 'description' => 'Table space for prints, cards, stationery and zines near the café area.'],
                ['label' => 'A8 - Live Demo Stand', 'size' => '10x20 ft', 'description' => 'Open stand suited to live demonstrations such as pottery wheel, weaving or painting.'],
            ],
            EventCategory::MUSIC_ENTERTAINMENT->value => [
                ['label' => 'M1 - Main Stage Merch', 'size' => '10x10 ft', 'description' => 'Merchandise tent beside the main stage with high foot traffic between sets.'],
                ['label' => 'M2 - Main Stage Merch 2', 'size' => '10x10 ft', 'description' => 'Next to M1, suited to band shirts, posters and stickers.'],
                ['label' => 'M3 - Vinyl & Records', 'size' => '10x20 ft', 'description' => 'Wide stand with space for crates and a listening station with power.'],
                ['label' => 'M4 - Instrument Showcase', 'size' => '20x20 ft', 'description' => 'Larger space for guitars, keyboards and amps, with a quiet-hour test area.'],
                ['label' => 'M5 - Side Stage Stand', 'size' => '10x10 ft', 'description' => 'Stand by the second stage, suited to small merchandise and accessories.'],
                ['label' => 'M6 - Street Performer Spot', 'size' => '10x10 ft', 'description' => 'Open pitch for buskers, magicians or street performers, with hat-passing allowed.'],
                ['label' => 'M7 - Poster & Print Table', 'size' => '10x10 ft', 'description' => 'Table space for gig posters, art prints and band artwork.'],
                ['label' => 'M8 - Refreshment Cart', 'size' => '10x10 ft', 'description' => 'Small cart space for drinks and snacks between the two stages.'],
            ],
            EventCategory::CLOTHING_ACCESSORIES->value => [
                ['label' => 'C1 - Runway Front', 'size' => '10x20 ft', 'description' => 'Front-row stand beside the runway, with two clothing racks and a mirror.'],
                ['label' => 'C2 - Designer Corner', 'size' => '20x20 ft', 'description' => 'Corner space with a changing area and room for a full collection display.'],
                ['label' => 'C3 - Vintage Rack Row 1', 'size' => '10x10 ft', 'description' => 'Space for three racks of vintage and second-hand clothing.'],
                ['label' => 'C4 - Vintage Rack Row 2', 'size' => '10x10 ft', 'description' => 'Next to C3, with a mirror and shared fitting area.'],
                ['label' => 'C5 - Jewellery Display', 'size' => '10x10 ft', 'description' => 'Table and case space for jewellery, watches and small accessories.'],
                ['label' => 'C6 - Leather Goods', 'size' => '10x10 ft', 'description' => 'Covered space for bags, belts and wallets, away from direct sun.'],
                ['label' => 'C7 - Hats & Scarves', 'size' => '10x10 ft', 'description' => 'Stand with hanging space for hats, scarves and seasonal accessories.'],
                ['label' => 'C8 - Tailoring Corner', 'size' => '10x10 ft', 'description' => 'Quiet corner with power for a sewing machine, for alterations and repairs.'],
            ],
            EventCategory::HOME_DECOR->value => [
                ['label' => 'H1 - Showroom Feature', 'size' => '20x20 ft', 'description' => 'Large space to stage a room set with furniture, rugs and lighting.'],
                ['label' => 'H2 - Furniture Row 1', 'size' => '10x20 ft', 'description' => 'Wide space for furniture pieces, with floor protection supplied.'],
                ['label' => 'H3 - Furniture Row 2', 'size' => '10x20 ft', 'description' => 'Next to H2, suited to tables, shelving and handmade wood pieces.'],
                ['label' => 'H4 - Candle & Fragrance Table', 'size' => '10x10 ft', 'description' => 'Tabletop space for candles, diffusers and home fragrance near the entrance.'],
                ['label' => 'H5 - Planters & Greenery', 'size' => '10x10 ft', 'description' => 'Space for planters, terrariums and potted plants, with water access nearby.'],
                ['label' => 'H6 - Wall Art & Mirrors', 'size' => '10x10 ft', 'description' => 'Wall-backed space for framed art, mirrors and hanging decor.'],
                ['label' => 'H7 - Textiles & Cushions', 'size' => '10x10 ft', 'description' => 'Space for cushions, throws, tablecloths and linens, with hanging rails.'],
                ['label' => 'H8 - Lighting Corner', 'size' => '10x10 ft', 'description' => 'Corner space with power for lamps and light fixtures.'],
            ],
            EventCategory::HEALTH_BEAUTY->value => [
                ['label' => 'B1 - Skincare Feature', 'size' => '10x20 ft', 'description' => 'Wide stand near the entrance, suited to skincare brands with product sampling.'],
                ['label' => 'B2 - Natural Soap Table', 'size' => '10x10 ft', 'description' => 'Table space for soaps, bath bombs and body care, with a hand-washing sink nearby.'],
                ['label' => 'B3 - Aromatherapy Stand', 'size' => '10x10 ft', 'description' => 'Ventilated stand for essential oils and aromatherapy products.'],
                ['label' => 'B4 - Massage Chair Station', 'size' => '10x10 ft', 'description' => 'Quiet space for chair massage or short treatments, with a privacy screen.'],
                ['label' => 'B5 - Fitness Demo Area', 'size' => '20x20 ft', 'description' => 'Open floor with mats for fitness classes, yoga or movement demos.'],
                ['label' => 'B6 - Hair & Nail Bar', 'size' => '10x10 ft', 'description' => 'Stand with power and seating for hair styling or nail services.'],
                ['label' => 'B7 - Supplements & Teas', 'size' => '10x10 ft', 'description' => 'Table space for herbal teas, vitamins and wellness drinks, with a sampling area.'],
                ['label' => 'B8 - Wellness Practitioner Booth', 'size' => '10x10 ft', 'description' => 'Small private booth for consultations with naturopaths and nutritionists.'],
            ],
            EventCategory::OTHER->value => [
                ['label' => 'O1 - Community Hub', 'size' => '10x20 ft', 'description' => 'Wide stand for local groups and non-profits, near the information desk.'],
                ['label' => 'O2 - Startup Showcase', 'size' => '10x10 ft', 'description' => 'Table and power for early-stage companies to demo their products.'],
                ['label' => 'O3 - Toy & Game Maker', 'size' => '10x10 ft', 'description' => 'Space for handmade toys and board games, with a play area next to it.'],
                ['label' => 'O4 - Kids\' Activity Stand', 'size' => '10x20 ft', 'description' => 'Stand suited to children\'s crafts, face painting or small activities.'],
                ['label' => 'O5 - Pet Products', 'size' => '10x10 ft', 'description' => 'Table space for pet treats, accessories and grooming products.'],
                ['label' => 'O6 - Book & Stationery Table', 'size' => '10x10 ft', 'description' => 'Table space for books, zines, cards and stationery.'],
                ['label' => 'O7 - Outdoor Gear', 'size' => '10x20 ft', 'description' => 'Wide stand for camping, cycling and outdoor equipment makers.'],
                ['label' => 'O8 - Local Services Table', 'size' => '10x10 ft', 'description' => 'Table space for local trades and services such as photographers and printers.'],
            ],
        ];
    }
}
