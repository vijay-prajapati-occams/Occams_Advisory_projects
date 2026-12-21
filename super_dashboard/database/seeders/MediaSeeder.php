<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\MediaAsset;
use App\Services\Media\MediaLibrary;
use Illuminate\Database\Seeder;

/**
 * Imports the bundled demo photography (see database/seeders/media/CREDITS.md for sources and licences)
 * into the shared media library and attaches hero / card images to the destinations.
 */
class MediaSeeder extends Seeder
{
    public function run(MediaLibrary $library): void
    {
        $manifestPath = database_path('seeders/media/manifest.php');

        if (! is_file($manifestPath)) {
            $this->command?->warn('No media manifest found – skipping demo photography.');

            return;
        }

        foreach (require $manifestPath as $group => $images) {
            $folder = $group === 'general' ? 'stock' : 'destinations/'.$group;

            foreach ($images as $image) {
                $path = database_path('seeders/media/'.$image['file']);

                if (! is_file($path)) {
                    continue;
                }

                $checksumCandidate = MediaAsset::query()->where('folder', $folder)->where('original_name', basename($image['file']))->exists();

                if ($checksumCandidate) {
                    continue; // already imported
                }

                $library->importFromPath($path, [
                    'folder' => $folder,
                    'alt_text' => $image['alt'] ?? null,
                    'credit' => $image['credit'] ?? null,
                    'source_url' => $image['source_url'] ?? null,
                    'tags' => $image['tags'] ?? [],
                ]);
            }

            if ($group === 'general') {
                continue;
            }

            $destination = Destination::where('slug', $group)->first();
            $pool = MediaAsset::query()->where('folder', $folder)->orderBy('id')->get();

            if ($destination && $pool->isNotEmpty()) {
                $heroes = $pool->filter(fn (MediaAsset $a) => in_array('hero', $a->tags ?? [], true))->values();

                $destination->update([
                    'hero_media_id' => ($heroes->get(0) ?? $pool->first())->id,
                    'card_media_id' => ($heroes->get(1) ?? $pool->get(1) ?? $pool->first())->id,
                ]);
            }
        }
    }
}
