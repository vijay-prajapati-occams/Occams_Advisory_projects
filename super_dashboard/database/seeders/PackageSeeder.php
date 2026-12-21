<?php

namespace Database\Seeders;

use App\Enums\PackageStatus;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\PackageCategory;
use App\Models\TravelPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/** Master demo packages from database/seeders/data/packages/*.php. All prices are flagged as sample pricing. */
class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $categories = PackageCategory::pluck('id', 'slug');

        foreach (glob(database_path('seeders/data/packages/*.php')) as $file) {
            $destination = Destination::where('slug', basename($file, '.php'))->first();

            if (! $destination) {
                continue;
            }

            $pool = MediaAsset::query()->where('folder', 'destinations/'.$destination->slug)->orderBy('id')->get();
            $created = [];

            foreach (require $file as $index => $data) {
                $package = TravelPackage::updateOrCreate(['slug' => $data['slug']], [
                    'destination_id' => $destination->id,
                    'package_category_id' => $categories[$data['category']] ?? null,
                    'title' => $data['title'],
                    'city' => $data['city'],
                    'duration_days' => $data['duration_days'],
                    'duration_nights' => $data['duration_nights'],
                    'short_description' => $data['short_description'],
                    'description' => $data['description'],
                    'highlights' => $data['highlights'],
                    'starting_price' => $data['starting_price'],
                    'currency' => $data['currency'],
                    'pricing_type' => $data['pricing_type'],
                    'is_sample_pricing' => true,
                    'is_featured' => $data['is_featured'],
                    'status' => PackageStatus::Published,
                    'sort_order' => $index,
                    'accommodation' => $data['accommodation'],
                    'transfers' => $data['transfers'],
                    'visa_info' => $data['visa_info'],
                    'travel_notes' => $data['travel_notes'],
                    'cancellation_policy' => $data['cancellation_policy'],
                    'terms' => $data['terms'],
                    'faqs' => $data['faqs'],
                ]);
                $package->forceFill(['content_updated_at' => now()])->save();

                $this->attachImages($package, $pool, $data['image_tags'] ?? [], $index);

                $package->itineraries()->delete();
                foreach ($data['itinerary'] as $order => $day) {
                    $itinerary = $package->itineraries()->create([
                        'day_number' => $day['day'],
                        'title' => $day['title'],
                        'description' => $day['description'],
                        'activities' => $day['activities'],
                        'hotel' => $day['hotel'],
                        'transfers' => $day['transfers'],
                        'meals' => $day['meals'],
                        'notes' => $day['notes'],
                        'sort_order' => $order,
                    ]);

                    // One illustrative day image per package demonstrates the day-gallery feature.
                    if ($order === 1 && $pool->isNotEmpty()) {
                        $asset = $pool[($index * 3 + 5) % $pool->count()];
                        $package->media()->create([
                            'media_asset_id' => $asset->id, 'package_itinerary_id' => $itinerary->id,
                            'role' => 'day', 'alt_text' => $asset->alt_text, 'sort_order' => 0,
                        ]);
                    }
                }

                $package->inclusions()->delete();
                $package->exclusions()->delete();
                foreach ($data['inclusions'] as $order => $text) {
                    $package->inclusions()->create(['text' => $text, 'sort_order' => $order]);
                }
                foreach ($data['exclusions'] as $order => $text) {
                    $package->exclusions()->create(['text' => $text, 'sort_order' => $order]);
                }

                $created[] = $package;
            }

            // Related packages: the other itineraries in the same destination.
            foreach ($created as $package) {
                $package->related()->sync(
                    collect($created)->where('id', '!=', $package->id)->take(3)->values()
                        ->mapWithKeys(fn (TravelPackage $other, int $i) => [$other->id => ['sort_order' => $i]])->all()
                );
            }
        }
    }

    /** Pick a cover that matches the package's image tags, then a varied gallery – rotating so packages differ. */
    private function attachImages(TravelPackage $package, Collection $pool, array $tags, int $index): void
    {
        if ($pool->isEmpty()) {
            return;
        }

        $count = $pool->count();
        $matching = $pool->filter(fn (MediaAsset $a) => array_intersect($tags, $a->tags ?? []) !== [])->values();
        $candidates = $matching->isNotEmpty() ? $matching : $pool;

        $cover = $candidates[$index % $candidates->count()];
        $heroes = $pool->filter(fn (MediaAsset $a) => in_array('hero', $a->tags ?? [], true))->values();
        $banner = $heroes->isNotEmpty() ? $heroes[($index + 1) % $heroes->count()] : $cover;

        $package->forceFill(['cover_media_id' => $cover->id, 'banner_media_id' => $banner->id])->save();

        $package->media()->where('role', 'gallery')->delete();

        $gallery = collect([$cover]);
        for ($i = 0; $gallery->count() < min(6, $count) && $i < $count * 2; $i++) {
            $asset = $pool[($index * 2 + $i * 5 + 1) % $count];
            if (! $gallery->contains('id', $asset->id)) {
                $gallery->push($asset);
            }
        }

        foreach ($gallery->values() as $order => $asset) {
            $package->media()->create([
                'media_asset_id' => $asset->id, 'role' => 'gallery', 'alt_text' => $asset->alt_text, 'sort_order' => $order,
            ]);
        }
    }
}
