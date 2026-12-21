<?php

namespace App\Actions\Catalog;

use App\Models\PackageItinerary;
use App\Models\TravelPackage;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;

/**
 * Creates or updates a master travel package together with everything that hangs off it
 * (itinerary days + day images, gallery, inclusions, exclusions, related packages) in one transaction.
 *
 * Master packages are referenced by agency websites, never copied – so after a save the
 * package's content timestamp is bumped and every website selling it is told to refresh.
 */
class SavePackage
{
    /** Scalar / JSON columns written straight from the validated payload. */
    private const array ATTRIBUTES = [
        'destination_id', 'package_category_id', 'title', 'slug', 'city', 'duration_days', 'duration_nights',
        'short_description', 'description', 'highlights', 'starting_price', 'currency', 'pricing_type',
        'is_sample_pricing', 'is_featured', 'status', 'sort_order', 'cover_media_id', 'banner_media_id',
        'video_url', 'accommodation', 'transfers', 'visa_info', 'travel_notes', 'cancellation_policy', 'terms',
        'faqs', 'seo_title', 'seo_description',
    ];

    public function __construct(private readonly TouchAgencies $touch, private readonly AuditLogger $audit) {}

    /**
     * @param  array<string, mixed>  $data  normalised output of SavePackageRequest::payload()
     */
    public function handle(?TravelPackage $package, array $data): TravelPackage
    {
        return DB::transaction(function () use ($package, $data): TravelPackage {
            $package ??= new TravelPackage;
            $wasNew = ! $package->exists;

            $package->fill(array_intersect_key($data, array_flip(self::ATTRIBUTES)));
            $attributesChanged = $package->isDirty();
            $package->content_updated_at = now();
            $package->save();

            $this->syncItinerary($package, $data['itinerary'] ?? []);
            $this->syncGallery($package, $data['gallery'] ?? []);
            $this->syncList($package, 'inclusions', $data['inclusions'] ?? []);
            $this->syncList($package, 'exclusions', $data['exclusions'] ?? []);
            $this->syncRelated($package, $data['related_ids'] ?? []);

            // The model observer logs attribute changes; an itinerary-only edit would otherwise leave no trace.
            if (! $wasNew && ! $attributesChanged) {
                $this->audit->record('travel_package.content_updated', "Travel package \"{$package->title}\" content updated", $package);
            }

            $this->touch->forPackage($package);

            return $package;
        });
    }

    /**
     * Days arrive in display order. Existing rows are matched by id so their images and ids stay stable.
     *
     * @param  list<array<string, mixed>>  $days
     */
    private function syncItinerary(TravelPackage $package, array $days): void
    {
        $existing = PackageItinerary::query()->where('travel_package_id', $package->id)->get()->keyBy('id');
        $kept = [];

        foreach (array_values($days) as $position => $day) {
            $row = isset($day['id']) ? $existing->get((int) $day['id']) : null;
            $row ??= new PackageItinerary(['travel_package_id' => $package->id]);

            $row->fill([
                'day_number' => (int) $day['day_number'],
                'title' => $day['title'],
                'description' => $day['description'] ?? null,
                'activities' => $day['activities'] ?? [],
                'hotel' => $day['hotel'] ?? null,
                'transfers' => $day['transfers'] ?? null,
                'meals' => $day['meals'] ?? [],
                'notes' => $day['notes'] ?? null,
                'sort_order' => $position,
            ])->save();

            $kept[] = $row->id;

            $package->media()->where('role', 'day')->where('package_itinerary_id', $row->id)->delete();

            foreach (array_values($day['media'] ?? []) as $order => $image) {
                $package->media()->create([
                    'media_asset_id' => (int) $image['media_asset_id'],
                    'package_itinerary_id' => $row->id,
                    'role' => 'day',
                    'caption' => $image['caption'] ?? null,
                    'alt_text' => $image['alt_text'] ?? null,
                    'sort_order' => $order,
                ]);
            }
        }

        // Removed days take their images with them (FK cascade).
        PackageItinerary::query()->where('travel_package_id', $package->id)->whereNotIn('id', $kept)->delete();
    }

    /** @param  list<array<string, mixed>>  $images */
    private function syncGallery(TravelPackage $package, array $images): void
    {
        $package->media()->where('role', 'gallery')->delete();

        foreach (array_values($images) as $order => $image) {
            $package->media()->create([
                'media_asset_id' => (int) $image['media_asset_id'],
                'role' => 'gallery',
                'caption' => $image['caption'] ?? null,
                'alt_text' => $image['alt_text'] ?? null,
                'sort_order' => $order,
            ]);
        }
    }

    /**
     * @param  'inclusions'|'exclusions'  $relation
     * @param  list<string>  $lines
     */
    private function syncList(TravelPackage $package, string $relation, array $lines): void
    {
        $package->{$relation}()->delete();

        $package->{$relation}()->createMany(
            collect($lines)->values()->map(fn (string $text, int $order) => ['text' => $text, 'sort_order' => $order])->all(),
        );
    }

    /** @param  list<int>  $ids */
    private function syncRelated(TravelPackage $package, array $ids): void
    {
        $ids = array_values(array_filter(array_unique(array_map('intval', $ids)), fn (int $id) => $id !== $package->id));

        $package->related()->sync(
            collect($ids)->mapWithKeys(fn (int $id, int $order) => [$id => ['sort_order' => $order]])->all(),
        );
    }
}
