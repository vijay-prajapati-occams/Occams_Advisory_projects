<?php

namespace Database\Seeders;

use App\Enums\DestinationType;
use App\Models\Country;
use App\Models\Destination;
use App\Models\PackageCategory;
use App\Models\Region;
use Illuminate\Database\Seeder;

/** Countries, regions, the six launch destinations and the package categories. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            // name, iso2, continent, currency, lat, lng
            ['United Arab Emirates', 'AE', 'Asia', 'AED', 23.4241, 53.8478],
            ['Thailand', 'TH', 'Asia', 'THB', 15.8700, 100.9925],
            ['Singapore', 'SG', 'Asia', 'SGD', 1.3521, 103.8198],
            ['Malaysia', 'MY', 'Asia', 'MYR', 4.2105, 101.9758],
            ['Indonesia', 'ID', 'Asia', 'IDR', -0.7893, 113.9213],
            ['Maldives', 'MV', 'Asia', 'MVR', 3.2028, 73.2207],
            ['Vietnam', 'VN', 'Asia', 'VND', 14.0583, 108.2772],
            ['Turkey', 'TR', 'Europe', 'TRY', 38.9637, 35.2433],
            ['India', 'IN', 'Asia', 'INR', 20.5937, 78.9629],
            ['Sri Lanka', 'LK', 'Asia', 'LKR', 7.8731, 80.7718],
            ['Japan', 'JP', 'Asia', 'JPY', 36.2048, 138.2529],
            ['France', 'FR', 'Europe', 'EUR', 46.2276, 2.2137],
            ['Italy', 'IT', 'Europe', 'EUR', 41.8719, 12.5674],
            ['Switzerland', 'CH', 'Europe', 'CHF', 46.8182, 8.2275],
            ['Egypt', 'EG', 'Africa', 'EGP', 26.8206, 30.8025],
        ];

        foreach ($countries as [$name, $iso, $continent, $currency, $lat, $lng]) {
            Country::updateOrCreate(['iso2' => $iso], [
                'name' => $name, 'slug' => str($name)->slug()->toString(), 'continent' => $continent,
                'currency_code' => $currency, 'latitude' => $lat, 'longitude' => $lng, 'is_active' => true,
            ]);
        }

        $country = fn (string $iso) => Country::where('iso2', $iso)->firstOrFail();
        $region = fn (string $iso, string $name) => Region::updateOrCreate(
            ['country_id' => $country($iso)->id, 'slug' => str($name)->slug()->toString()], ['name' => $name],
        );

        $destinations = [
            [
                'slug' => 'dubai', 'name' => 'Dubai', 'iso' => 'AE', 'region' => 'Dubai Emirate', 'type' => DestinationType::City,
                'lat' => 25.2048, 'lng' => 55.2708, 'best_time' => 'November to March',
                'tagline' => 'Where desert calm meets a skyline of superlatives',
                'summary' => 'Soaring towers, golden dunes, historic souks and warm Gulf beaches — all within an easy drive of each other.',
                'description' => "Dubai packs remarkable variety into a compact city. Mornings can begin in the lanes of Al Fahidi and the spice and gold souks along Dubai Creek, and end on an observation deck high above Downtown.\n\nBeyond the city, the desert offers dune drives, camel treks and quiet starlit evenings, while the coastline around Jumeirah and the Palm is lined with beaches and resorts. Abu Dhabi and its landmark mosque are a comfortable day trip away.",
            ],
            [
                'slug' => 'thailand', 'name' => 'Thailand', 'iso' => 'TH', 'region' => null, 'type' => DestinationType::Country,
                'lat' => 13.7563, 'lng' => 100.5018, 'best_time' => 'November to early April',
                'tagline' => 'Temples, islands and street food, in one easy-going country',
                'summary' => 'Glittering temples in Bangkok, misty northern hills around Chiang Mai and limestone islands in the Andaman Sea.',
                'description' => "Thailand rewards almost every style of travel. Bangkok pairs riverside temples and palaces with markets and a celebrated street-food scene. In the north, Chiang Mai and Chiang Rai offer old city walls, hill temples and forested mountains.\n\nSouth of the capital, Phuket, Krabi and the Phi Phi islands are known for longtail boats, sheer limestone cliffs and clear water, while Koh Samui and its neighbours anchor the Gulf coast.",
            ],
            [
                'slug' => 'singapore', 'name' => 'Singapore', 'iso' => 'SG', 'region' => null, 'type' => DestinationType::Country,
                'lat' => 1.3521, 'lng' => 103.8198, 'best_time' => 'February to April',
                'tagline' => 'A garden city of bold architecture and world-class food',
                'summary' => 'A compact, green city-state where futuristic gardens, heritage districts and hawker centres sit side by side.',
                'description' => "Singapore is one of the easiest cities in Asia to explore. Marina Bay brings together its most recognisable sights, including the Supertrees and conservatories of Gardens by the Bay.\n\nA short ride away, Chinatown, Little India and Kampong Glam show the city's layered heritage, and hawker centres serve dishes from every community. Sentosa adds beaches and family attractions just off the southern coast.",
            ],
            [
                'slug' => 'malaysia', 'name' => 'Malaysia', 'iso' => 'MY', 'region' => null, 'type' => DestinationType::Country,
                'lat' => 3.1390, 'lng' => 101.6869, 'best_time' => 'March to October (west coast: December to March)',
                'tagline' => 'Rainforest, tea highlands and island sunsets',
                'summary' => 'From the Petronas Towers and Batu Caves to Penang heritage streets, Cameron Highlands tea estates and the beaches of Langkawi.',
                'description' => "Malaysia combines a modern capital with some of the oldest rainforest on earth. Kuala Lumpur is home to the Petronas Twin Towers, lively food streets and the limestone Batu Caves on its edge.\n\nNorth along the peninsula, George Town in Penang is known for its heritage shophouses and street art, the Cameron Highlands for cool air and rolling tea plantations, and Langkawi for beaches, mangroves and its sky bridge.",
            ],
            [
                'slug' => 'bali', 'name' => 'Bali', 'iso' => 'ID', 'region' => 'Bali Province', 'type' => DestinationType::Area,
                'lat' => -8.4095, 'lng' => 115.1889, 'best_time' => 'April to October',
                'tagline' => 'Island of temples, rice terraces and long golden evenings',
                'summary' => 'Terraced rice fields around Ubud, sea temples on dramatic cliffs, surf beaches and the rugged coastline of Nusa Penida.',
                'description' => "Bali's landscapes change quickly: emerald rice terraces and forested ravines around Ubud, volcanic lakes and temples in the highlands, and long beaches in the south.\n\nDaily life is shaped by Balinese Hindu traditions, visible in offerings, ceremonies and temples such as Tanah Lot and Uluwatu. Offshore, Nusa Penida and the Gili islands add cliffs, bays and snorkelling.",
            ],
            [
                'slug' => 'maldives', 'name' => 'Maldives', 'iso' => 'MV', 'region' => null, 'type' => DestinationType::Country,
                'lat' => 4.1755, 'lng' => 73.5093, 'best_time' => 'November to April',
                'tagline' => 'Turquoise lagoons and villas over the water',
                'summary' => 'Coral atolls scattered across the Indian Ocean, with white sandbanks, clear lagoons and some of the world\'s best snorkelling.',
                'description' => "The Maldives is made up of around 1,200 coral islands grouped into atolls. Most stays centre on a single island resort, reached from Malé by speedboat or seaplane.\n\nDays revolve around the water — snorkelling over house reefs, diving with manta rays and reef sharks, sandbank picnics and sunset cruises — with overwater villas offering direct access to the lagoon.",
            ],
        ];

        foreach ($destinations as $order => $d) {
            Destination::updateOrCreate(['slug' => $d['slug']], [
                'country_id' => $country($d['iso'])->id,
                'region_id' => $d['region'] ? $region($d['iso'], $d['region'])->id : null,
                'name' => $d['name'],
                'type' => $d['type'],
                'tagline' => $d['tagline'],
                'summary' => $d['summary'],
                'description' => $d['description'],
                'best_time' => $d['best_time'],
                'latitude' => $d['lat'],
                'longitude' => $d['lng'],
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => $order,
            ]);
        }

        $categories = [
            ['honeymoon', 'Honeymoon', 'heart', 'Romantic escapes for two.'],
            ['family', 'Family', 'users', 'Relaxed pacing and activities for all ages.'],
            ['luxury', 'Luxury', 'gem', 'Premium stays and private experiences.'],
            ['adventure', 'Adventure', 'mountain', 'Active trips and the great outdoors.'],
            ['beach', 'Beach', 'umbrella', 'Sun, sand and island time.'],
            ['city-break', 'City Break', 'building', 'Short urban getaways.'],
            ['culture-heritage', 'Culture & Heritage', 'landmark', 'History, temples and local traditions.'],
            ['wellness', 'Wellness', 'leaf', 'Slow travel, spas and retreats.'],
            ['group-tours', 'Group Tours', 'bus', 'Escorted departures for groups.'],
            ['budget', 'Budget', 'wallet', 'Great value itineraries.'],
        ];

        foreach ($categories as $order => [$slug, $name, $icon, $description]) {
            PackageCategory::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'description' => $description, 'is_active' => true, 'sort_order' => $order,
            ]);
        }
    }
}
