<?php

namespace App\Actions\Catalog;

use App\Models\TravelPackage;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Soft-deletes a master package that no agency website uses any more.
 * The slug is released so a new package can reuse it; "related package" links to it are removed.
 */
class DeletePackage
{
    public function __construct(private readonly AuditLogger $audit) {}

    /** Number of live agency websites that have the package assigned. */
    public function usage(TravelPackage $package): int
    {
        return $package->agencies()->count();
    }

    public function handle(TravelPackage $package): void
    {
        DB::transaction(function () use ($package): void {
            $title = $package->title;

            $this->audit->withoutLogging(function () use ($package): void {
                // Assignments left behind by deleted (soft-deleted) agencies would otherwise point at a missing package.
                $package->agencyPackages()->withoutGlobalScopes()->get()->each->delete();

                DB::table('package_related')->where('travel_package_id', $package->id)->orWhere('related_package_id', $package->id)->delete();

                $package->forceFill(['slug' => Str::limit($package->slug, 200, '').'-deleted-'.$package->id])->saveQuietly();
                $package->delete();
            });

            $this->audit->record('travel_package.deleted', "Travel package \"{$title}\" was deleted", $package);
        });
    }
}
