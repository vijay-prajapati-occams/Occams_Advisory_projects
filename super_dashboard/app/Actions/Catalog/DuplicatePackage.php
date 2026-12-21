<?php

namespace App\Actions\Catalog;

use App\Enums\PackageStatus;
use App\Models\PackageItinerary;
use App\Models\TravelPackage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Copies a master package into a new DRAFT master package (itinerary, images, lists and related packages included).
 * This is a catalogue tool for building a variation of a tour – it is never used to give an agency "its own" copy.
 */
class DuplicatePackage
{
    public function handle(TravelPackage $source): TravelPackage
    {
        return DB::transaction(function () use ($source): TravelPackage {
            $source->load(['itineraries.media', 'gallery', 'inclusions', 'exclusions', 'related:id']);

            $title = Str::limit($source->title, 240, '').' (Copy)';

            $copy = $source->replicate(['view_count', 'content_updated_at', 'deleted_at']);
            $copy->title = $title;
            $copy->slug = UniqueSlug::make(TravelPackage::class, $source->slug.'-copy', max: 200);
            $copy->status = PackageStatus::Draft;
            $copy->is_featured = false;
            $copy->view_count = 0;
            $copy->content_updated_at = now();
            $copy->save();

            foreach ($source->itineraries as $day) {
                /** @var PackageItinerary $newDay */
                $newDay = $copy->itineraries()->create($day->only([
                    'day_number', 'title', 'description', 'activities', 'hotel', 'transfers', 'meals', 'notes', 'sort_order',
                ]));

                foreach ($day->media as $image) {
                    $copy->media()->create([
                        ...$image->only(['media_asset_id', 'role', 'caption', 'alt_text', 'sort_order']),
                        'package_itinerary_id' => $newDay->id,
                    ]);
                }
            }

            foreach ($source->gallery as $image) {
                $copy->media()->create($image->only(['media_asset_id', 'role', 'caption', 'alt_text', 'sort_order']));
            }

            $copy->inclusions()->createMany($source->inclusions->map->only(['text', 'sort_order'])->all());
            $copy->exclusions()->createMany($source->exclusions->map->only(['text', 'sort_order'])->all());

            $copy->related()->sync(
                $source->related->mapWithKeys(fn (TravelPackage $related) => [$related->id => ['sort_order' => $related->pivot->sort_order]])->all(),
            );

            return $copy;
        });
    }
}
