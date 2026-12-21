<?php

namespace Database\Seeders;

use App\Actions\Agency\GenerateWebsite;
use App\Actions\Agency\WebsiteBlueprint;
use App\Actions\Leads\SubmitInquiry;
use App\Enums\RoleSlug;
use App\Models\Agency;
use App\Models\Destination;
use App\Models\Role;
use App\Models\Theme;
use App\Models\User;
use App\Services\Media\MediaLibrary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Event;

/**
 * Three clearly fictional sample agencies generated through the real one-click pipeline,
 * each on a different theme / destination / palette but sharing the same master packages.
 * Contact details use reserved example domains and 555 numbers.
 */
class DemoSeeder extends Seeder
{
    public function run(GenerateWebsite $generate, MediaLibrary $media, SubmitInquiry $submit): void
    {
        $owner = User::where('email', env('ADMIN_EMAIL', 'admin@example.com'))->first();

        $agencies = [
            [
                'key' => '0b9f6a52-4c1e-4f0a-9c53-000000000001',
                'name' => 'Royal Horizon Travels', 'slug' => 'royal-horizon', 'theme' => 'luxe-voyage', 'destinations' => ['dubai'],
                'tagline' => 'Dubai, composed for the discerning traveller',
                'short_description' => 'A boutique travel studio designing refined Dubai journeys — from skyline suites to private desert evenings.',
                'about' => "Royal Horizon Travels is a sample agency created to demonstrate the Luxe Voyage theme.\n\nWe plan Dubai itineraries around how you like to travel: unhurried mornings, memorable tables and experiences arranged privately wherever possible.",
                'email' => 'hello@royal-horizon.example', 'phone' => '+971 4 555 0100', 'whatsapp' => '+971 50 555 0100',
                'address' => 'Sample Tower, Level 12', 'city' => 'Dubai', 'country' => 'United Arab Emirates',
                'tokens' => ['primary' => '#0f2440', 'secondary' => '#f3ecdf', 'accent' => '#c6a15b', 'header' => '#0f2440', 'footer' => '#0a1a30', 'button' => '#c6a15b', 'text' => '#1b2433', 'background' => '#fbf8f2'],
                'social' => ['instagram' => 'https://www.instagram.com/', 'facebook' => 'https://www.facebook.com/'],
                'hours' => [['label' => 'Sunday – Thursday', 'value' => '9:00 – 18:00'], ['label' => 'Friday – Saturday', 'value' => 'By appointment']],
                'logo' => ['R', '#0f2440', '#c6a15b', '#0f2440'],
            ],
            [
                'key' => '0b9f6a52-4c1e-4f0a-9c53-000000000002',
                'name' => 'Bluewave Holidays', 'slug' => 'bluewave', 'theme' => 'nova-travel', 'destinations' => ['thailand'],
                'tagline' => 'Easy, happy holidays to Thailand',
                'short_description' => 'Family-friendly Thailand holidays with clear pricing, flexible itineraries and friendly support.',
                'about' => "Bluewave Holidays is a sample agency created to demonstrate the Nova Travel theme.\n\nWe make Thailand simple to book: pick a package, tell us your dates and group size, and we tailor the rest.",
                'email' => 'trips@bluewave.example', 'phone' => '+66 2 555 0142', 'whatsapp' => '+66 81 555 0142',
                'address' => null, 'city' => 'Bangkok', 'country' => 'Thailand',
                'tokens' => ['primary' => '#0a66c2', 'secondary' => '#e9f3fc', 'accent' => '#ff7a45', 'header' => '#ffffff', 'footer' => '#0b2540', 'button' => '#0a66c2', 'text' => '#12233a', 'background' => '#ffffff'],
                'social' => ['instagram' => 'https://www.instagram.com/', 'youtube' => 'https://www.youtube.com/'],
                'hours' => [['label' => 'Monday – Saturday', 'value' => '9:00 – 19:00']],
                'logo' => ['B', '#ffffff', '#0a66c2', '#0b2540'],
            ],
            [
                'key' => '0b9f6a52-4c1e-4f0a-9c53-000000000003',
                'name' => 'Paradise Escapes', 'slug' => 'paradise', 'theme' => 'explore-wild', 'destinations' => ['bali', 'thailand', 'malaysia'],
                'tagline' => 'Wild Asia, beyond the postcard',
                'short_description' => 'Small-group and tailor-made adventures across Bali, Thailand and Malaysia: volcano treks, island hopping and rainforest trails.',
                'about' => "Paradise Escapes is a sample agency created to demonstrate the Explore Wild theme.\n\nOur trips trade crowded viewpoints for early starts, local guides and time outdoors.",
                'email' => 'hello@paradise-escapes.example', 'phone' => null, 'whatsapp' => '+62 811 555 0177',
                'address' => null, 'city' => 'Ubud', 'country' => 'Indonesia',
                'tokens' => ['primary' => '#14532d', 'secondary' => '#efe7d8', 'accent' => '#d9622b', 'header' => '#10281c', 'footer' => '#0e2218', 'button' => '#d9622b', 'text' => '#1d2a22', 'background' => '#faf6ee'],
                'social' => ['instagram' => 'https://www.instagram.com/'],
                'hours' => [],
                'logo' => ['P', '#faf6ee', '#d9622b', '#14532d'],
            ],
            [
                'key' => '0b9f6a52-4c1e-4f0a-9c53-000000000004',
                'name' => 'Meridian Travel Partners', 'slug' => 'meridian', 'theme' => 'atlas-elite', 'destinations' => ['singapore', 'malaysia', 'maldives'],
                'tagline' => 'Dependable travel programmes across Asia',
                'short_description' => 'Structured travel programmes for companies, groups and frequent travellers across Singapore, Malaysia and the Maldives.',
                'about' => "Meridian Travel Partners is a sample agency created to demonstrate the Atlas Elite theme.\n\nWe plan itineraries with clear scope, documented inclusions and one accountable point of contact.",
                'email' => 'desk@meridian-travel.example', 'phone' => '+65 6555 0188', 'whatsapp' => null,
                'address' => 'Sample Business Centre, Suite 08-01', 'city' => 'Singapore', 'country' => 'Singapore',
                'tokens' => ['primary' => '#1f2a30', 'secondary' => '#f1eee6', 'accent' => '#0f8b8d', 'header' => '#ffffff', 'footer' => '#161e23', 'button' => '#0f8b8d', 'text' => '#1f2a30', 'background' => '#fbfaf6'],
                'social' => ['linkedin' => 'https://www.linkedin.com/'],
                'hours' => [['label' => 'Monday – Friday', 'value' => '8:30 – 18:00']],
                'logo' => ['M', '#ffffff', '#0f8b8d', '#1f2a30'],
            ],
        ];

        foreach ($agencies as $definition) {
            if (Agency::where('idempotency_key', $definition['key'])->exists()) {
                continue;
            }

            [$letter, $foreground, $background, $ink] = $definition['logo'];
            $store = fn (string $svg, string $suffix, string $alt) => $media->store($svg, $definition['slug'].'-'.$suffix.'.svg', ['folder' => 'wizard-uploads', 'alt_text' => $alt], null, null, false);

            // A dark-ink logo for light surfaces and a light-ink variant for dark headers / footers.
            $logo = $store($this->monogram($letter, $definition['name'], $foreground, $background, $ink), 'logo', $definition['name'].' logo');
            $logoLight = $store($this->monogram($letter, $definition['name'], $foreground, $background, '#ffffff'), 'logo-light', $definition['name'].' logo (light)');
            $favicon = $store($this->favicon($letter, $foreground, $background), 'favicon', $definition['name'].' icon');

            $agency = $generate->handle(new WebsiteBlueprint(
                name: $definition['name'],
                themeId: Theme::where('key', $definition['theme'])->value('id'),
                destinationIds: Destination::whereIn('slug', $definition['destinations'])->pluck('id')->all(),
                slug: $definition['slug'],
                tagline: $definition['tagline'],
                shortDescription: $definition['short_description'],
                about: $definition['about'],
                email: $definition['email'],
                phone: $definition['phone'],
                whatsapp: $definition['whatsapp'],
                address: $definition['address'],
                city: $definition['city'],
                country: $definition['country'],
                socialLinks: $definition['social'],
                businessHours: $definition['hours'],
                logoMediaId: $logo->id,
                logoLightMediaId: $logoLight->id,
                faviconMediaId: $favicon->id,
                tokens: $definition['tokens'],
                publish: true,
                isDemo: true,
                idempotencyKey: $definition['key'],
                createdBy: $owner?->id,
            ));

            $this->sampleLeads($agency, $submit);
            $this->sampleTraffic($agency);
        }

        // A restricted Admin who can only work with the first sample agency.
        $manager = User::updateOrCreate(['email' => 'manager@example.com'], [
            'name' => 'Agency Manager', 'password' => env('ADMIN_PASSWORD', 'password'),
            'job_title' => 'Admin (restricted)', 'is_active' => true, 'email_verified_at' => now(),
        ]);
        $manager->roles()->sync([Role::where('slug', RoleSlug::Admin->value)->value('id')]);
        $manager->agencies()->sync(Agency::where('slug', 'royal-horizon')->pluck('id'));
    }

    /** Sample inquiries (source "sample") so lead screens are not empty on first run. */
    private function sampleLeads(Agency $agency, SubmitInquiry $submit): void
    {
        $packages = $agency->agencyPackages()->with('package')->orderBy('sort_order')->limit(3)->get();

        $people = [
            ['Sample Traveller One', 'traveller.one@example.com', '+1 202 555 0111', 2, 0, 'Looking at early next year for an anniversary trip. Could you suggest a hotel upgrade option?'],
            ['Sample Traveller Two', 'traveller.two@example.com', '+44 20 7946 0222', 2, 2, 'Family of four, school holidays. Is this itinerary suitable for children aged 6 and 9?'],
            ['Sample Traveller Three', 'traveller.three@example.com', null, 4, 0, 'Group of friends, flexible dates. Please send a quotation.'],
        ];

        Event::fakeFor(function () use ($agency, $submit, $packages, $people): void {
            foreach ($people as $i => [$name, $email, $phone, $adults, $children, $message]) {
                $inquiry = $submit->handle($agency, [
                    'type' => $i === 2 ? 'quotation_request' : 'inquiry',
                    'name' => $name, 'email' => $email, 'phone' => $phone,
                    'adults' => $adults, 'children' => $children,
                    'travel_date' => now()->addMonths(2 + $i)->toDateString(),
                    'package' => $packages->get($i)?->package?->slug,
                    'message' => $message,
                ]);

                $inquiry->lead?->forceFill(['source' => 'sample'])->save();
                $inquiry->forceFill(['created_at' => now()->subDays(1 + $i * 2), 'read_at' => $i === 0 ? null : now()])->save();
            }
        });
    }

    /**
     * Illustrative page-view history for the demo sites, so the analytics screens are not empty on first run.
     * Deterministic (no randomness) and only ever written for these sample agencies.
     */
    private function sampleTraffic(Agency $agency): void
    {
        $packages = $agency->agencyPackages()->with('package:id,slug')->orderBy('sort_order')->limit(4)->get();
        $rows = [];

        for ($daysAgo = 29; $daysAgo >= 0; $daysAgo--) {
            $date = now()->subDays($daysAgo);
            // A gentle upward trend with a weekend bump.
            $base = 18 + (29 - $daysAgo) + ($date->isWeekend() ? 14 : 0) + (($agency->id * 7 + $daysAgo * 3) % 9);

            $rows[] = ['agency_id' => $agency->id, 'travel_package_id' => null, 'date' => $date->toDateString(), 'path' => '/', 'views' => $base];
            $rows[] = ['agency_id' => $agency->id, 'travel_package_id' => null, 'date' => $date->toDateString(), 'path' => '/packages', 'views' => (int) round($base * 0.55)];

            foreach ($packages as $i => $assignment) {
                $rows[] = [
                    'agency_id' => $agency->id, 'travel_package_id' => $assignment->travel_package_id, 'date' => $date->toDateString(),
                    'path' => '/packages/'.$assignment->package->slug, 'views' => max(1, (int) round($base * (0.32 - $i * 0.06))),
                ];
            }
        }

        \Illuminate\Support\Facades\DB::table('page_view_stats')->insertOrIgnore($rows);
    }

    private function monogram(string $letter, string $name, string $foreground, string $background, string $ink): string
    {
        $name = htmlspecialchars($name, ENT_XML1);
        $width = 70 + (int) ceil(mb_strlen($name) * 12.6);

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 $width 56" width="$width" height="56" role="img" aria-label="$name">
          <rect x="2" y="6" width="44" height="44" rx="10" fill="$background"/>
          <text x="24" y="37" font-family="Georgia, 'Times New Roman', serif" font-size="26" font-weight="700" fill="$foreground" text-anchor="middle">$letter</text>
          <text x="60" y="36" font-family="Georgia, 'Times New Roman', serif" font-size="22" font-weight="600" fill="$ink">$name</text>
        </svg>
        SVG;
    }

    private function favicon(string $letter, string $foreground, string $background): string
    {
        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="64" height="64">
          <rect width="64" height="64" rx="14" fill="$background"/>
          <text x="32" y="44" font-family="Georgia, 'Times New Roman', serif" font-size="36" font-weight="700" fill="$foreground" text-anchor="middle">$letter</text>
        </svg>
        SVG;
    }
}
