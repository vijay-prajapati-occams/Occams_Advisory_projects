<?php

namespace App\Jobs;

use App\Models\MediaAsset;
use App\Services\Media\MediaLibrary;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/** Image optimisation is CPU-heavy, so uploads return immediately and variants are built on the queue. */
class GenerateMediaVariants implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public readonly int $mediaAssetId) {}

    public function handle(MediaLibrary $library): void
    {
        $asset = MediaAsset::query()->withoutGlobalScopes()->find($this->mediaAssetId);

        if ($asset !== null) {
            $library->generateVariants($asset);
        }
    }
}
