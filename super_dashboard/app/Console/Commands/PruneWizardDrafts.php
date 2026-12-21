<?php

namespace App\Console\Commands;

use App\Models\MediaAsset;
use App\Models\WebsiteDraft;
use App\Services\Media\MediaLibrary;
use Illuminate\Console\Command;

/** Removes abandoned "Create Website" drafts and logo uploads that were never attached to a website. */
class PruneWizardDrafts extends Command
{
    protected $signature = 'websites:prune-drafts {--days=14 : Delete unfinished drafts older than this many days}';

    protected $description = 'Delete abandoned website wizard drafts and their orphaned uploads';

    public function handle(MediaLibrary $library): int
    {
        $cutoff = now()->subDays(max(1, (int) $this->option('days')));

        $drafts = WebsiteDraft::query()->where('updated_at', '<', $cutoff)->delete();

        $uploads = MediaAsset::query()->whereNull('agency_id')->where('folder', 'wizard-uploads')->where('created_at', '<', $cutoff)->get();
        $uploads->each(fn (MediaAsset $asset) => $library->delete($asset));

        $this->info("Removed $drafts drafts and {$uploads->count()} orphaned uploads.");

        return self::SUCCESS;
    }
}
