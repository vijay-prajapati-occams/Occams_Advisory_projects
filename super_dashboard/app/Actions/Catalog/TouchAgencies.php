<?php

namespace App\Actions\Catalog;

use App\Models\Agency;
use App\Models\Destination;
use App\Models\PackageCategory;
use App\Models\TravelPackage;
use Illuminate\Database\Eloquent\Builder;

/**
 * Shared-update propagation: master catalogue data is referenced (never copied) by agency websites,
 * so after a master record changes every website that renders it must drop its cached content.
 */
class TouchAgencies
{
    /** Every agency that has the package assigned. Returns the number of websites touched. */
    public function forPackage(TravelPackage $package): int
    {
        return $this->touch(Agency::query()->whereIn('id', $package->agencyPackages()->withoutGlobalScopes()->select('agency_id')));
    }

    /**
     * Every agency that has any of the packages assigned.
     *
     * @param  list<int>  $packageIds
     */
    public function forPackages(array $packageIds): int
    {
        if ($packageIds === []) {
            return 0;
        }

        return $this->touch(Agency::query()->whereIn('id', fn ($q) => $q->select('agency_id')->from('agency_packages')->whereIn('travel_package_id', $packageIds)));
    }

    /** Agencies that feature the destination or sell a package in it. */
    public function forDestination(Destination $destination): int
    {
        return $this->forDestinations([$destination->getKey()]);
    }

    /** @param  list<int>  $destinationIds */
    public function forDestinations(array $destinationIds): int
    {
        if ($destinationIds === []) {
            return 0;
        }

        return $this->touch(Agency::query()->where(function (Builder $q) use ($destinationIds): void {
            $q->whereIn('id', fn ($sub) => $sub->select('agency_id')->from('agency_destinations')->whereIn('destination_id', $destinationIds))
                ->orWhereIn('id', fn ($sub) => $sub->select('agency_packages.agency_id')->from('agency_packages')
                    ->join('travel_packages', 'travel_packages.id', '=', 'agency_packages.travel_package_id')
                    ->whereIn('travel_packages.destination_id', $destinationIds));
        }));
    }

    /** Agencies that sell a package filed under the category. */
    public function forCategory(PackageCategory $category): int
    {
        return $this->touch(Agency::query()->whereIn('id', fn ($sub) => $sub->select('agency_packages.agency_id')->from('agency_packages')
            ->join('travel_packages', 'travel_packages.id', '=', 'agency_packages.travel_package_id')
            ->where('travel_packages.package_category_id', $category->getKey())));
    }

    private function touch(Builder $agencies): int
    {
        $count = 0;

        $agencies->eachById(function (Agency $agency) use (&$count): void {
            $agency->touchContent();
            $count++;
        });

        return $count;
    }
}
