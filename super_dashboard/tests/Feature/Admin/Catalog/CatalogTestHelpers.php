<?php

use App\Models\Country;
use App\Models\MediaAsset;
use App\Models\TravelPackage;

/** A shared-library (agency_id NULL) or agency-owned image row; no file is needed for these tests. */
function catalogImage(?int $agencyId = null, string $name = 'photo'): MediaAsset
{
    return MediaAsset::create([
        'agency_id' => $agencyId, 'disk' => 'public', 'path' => "media/$name-".uniqid().'.jpg', 'filename' => "$name.jpg",
        'original_name' => "$name.jpg", 'mime_type' => 'image/jpeg', 'kind' => 'image', 'size' => 1024, 'width' => 1600, 'height' => 900,
        'folder' => 'packages',
    ]);
}

function catalogCountry(string $name = 'Sri Lanka', string $iso2 = 'LK'): Country
{
    return Country::create(['name' => $name, 'slug' => str($name)->slug()->toString(), 'iso2' => $iso2, 'continent' => 'Asia', 'currency_code' => 'LKR', 'is_active' => true]);
}

/** A complete, valid payload for the master package editor. */
function packagePayload(int $destinationId, array $overrides = []): array
{
    return [
        'title' => 'Colombo & Kandy Explorer',
        'slug' => '',
        'destination_id' => $destinationId,
        'package_category_id' => null,
        'city' => 'Colombo',
        'duration_days' => 5,
        'duration_nights' => 4,
        'short_description' => 'Five days between the coast and the hill country.',
        'description' => "Start in Colombo.\n\nEnd in Kandy.",
        'highlights' => ['Temple of the Tooth', 'Scenic train ride'],
        'starting_price' => 899.5,
        'currency' => 'USD',
        'pricing_type' => 'per_person',
        'is_sample_pricing' => true,
        'is_featured' => false,
        'status' => 'published',
        'sort_order' => 3,
        'cover_media_id' => null,
        'banner_media_id' => null,
        'video_url' => null,
        'gallery' => [],
        'itinerary' => [
            ['id' => null, 'day_number' => 1, 'title' => 'Arrive in Colombo', 'description' => 'Meet your driver at the airport.', 'activities' => ['City walk'], 'hotel' => 'Harbour Hotel', 'transfers' => 'Private car', 'meals' => ['dinner'], 'notes' => null, 'media' => []],
            ['id' => null, 'day_number' => 2, 'title' => 'Train to Kandy', 'description' => 'Ride through tea country.', 'activities' => [], 'hotel' => null, 'transfers' => null, 'meals' => ['dinner', 'breakfast'], 'notes' => 'Carry a light jacket.', 'media' => []],
        ],
        'inclusions' => ['Daily breakfast', 'Private transfers'],
        'exclusions' => ['International flights'],
        'accommodation' => [['name' => 'Harbour Hotel', 'category' => '4-star', 'location' => 'Colombo Fort', 'nights' => 2, 'room_type' => 'Deluxe']],
        'transfers' => 'Private air-conditioned car throughout.',
        'visa_info' => 'ETA required before arrival.',
        'travel_notes' => null,
        'cancellation_policy' => 'Free cancellation up to 30 days before travel.',
        'terms' => null,
        'faqs' => [['question' => 'Is the train ticket included?', 'answer' => 'Yes, in reserved second class.']],
        'related_ids' => [],
        'seo_title' => null,
        'seo_description' => null,
        ...$overrides,
    ];
}

/** The editor payload that reproduces an existing package (to change one thing and save). */
function payloadFor(TravelPackage $package, array $overrides = []): array
{
    $package->load(['itineraries.media', 'gallery', 'inclusions', 'exclusions', 'related']);

    return packagePayload($package->destination_id, [
        'title' => $package->title,
        'slug' => $package->slug,
        'package_category_id' => $package->package_category_id,
        'city' => $package->city,
        'duration_days' => $package->duration_days,
        'duration_nights' => $package->duration_nights,
        'short_description' => $package->short_description,
        'description' => $package->description,
        'highlights' => $package->highlights ?? [],
        'starting_price' => $package->starting_price,
        'currency' => $package->currency,
        'pricing_type' => $package->pricing_type->value,
        'is_sample_pricing' => $package->is_sample_pricing,
        'is_featured' => $package->is_featured,
        'status' => $package->status->value,
        'sort_order' => $package->sort_order,
        'itinerary' => $package->itineraries->map(fn ($day) => [
            'id' => $day->id, 'day_number' => $day->day_number, 'title' => $day->title, 'description' => $day->description,
            'activities' => $day->activities ?? [], 'hotel' => $day->hotel, 'transfers' => $day->transfers, 'meals' => $day->meals ?? [],
            'notes' => $day->notes, 'media' => [],
        ])->all(),
        'inclusions' => $package->inclusions->pluck('text')->all(),
        'exclusions' => $package->exclusions->pluck('text')->all(),
        'accommodation' => $package->accommodation ?? [],
        'transfers' => $package->transfers,
        'visa_info' => $package->visa_info,
        'cancellation_policy' => $package->cancellation_policy,
        'faqs' => $package->faqs ?? [],
        'related_ids' => $package->related->pluck('id')->all(),
        ...$overrides,
    ]);
}
