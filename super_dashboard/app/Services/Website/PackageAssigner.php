<?php

namespace App\Services\Website;

use App\Enums\PackageStatus;
use App\Models\Agency;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageOverride;
use App\Models\TravelPackage;
use Illuminate\Support\Collection;

/**
 * Links master packages to an agency. Packages are referenced, never copied, so master
 * edits flow to every agency unless a field is explicitly overridden.
 */
class PackageAssigner
{
    public const int POPULAR_COUNT = 6;

    /**
     * Published master packages for the given destinations, best first.
     *
     * @param  list<int>  $destinationIds
     * @return Collection<int, TravelPackage>
     */
    public function suggestedFor(array $destinationIds): Collection
    {
        if ($destinationIds === []) {
            return collect();
        }

        return TravelPackage::query()
            ->where('status', PackageStatus::Published)
            ->whereIn('destination_id', $destinationIds)
            ->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id')
            ->get();
    }

    /**
     * Auto-assignment used when no explicit selection was made: every suggested package,
     * master-featured ones marked featured, the first few placed in the "popular" collection.
     *
     * @param  list<int>  $destinationIds
     * @return list<array{id: int, featured: bool, price: null, collections: list<string>}>
     */
    public function suggestedSelection(array $destinationIds): array
    {
        return $this->suggestedFor($destinationIds)->values()
            ->map(fn (TravelPackage $package, int $i) => [
                'id' => $package->id,
                'featured' => (bool) $package->is_featured,
                'price' => null,
                'collections' => $i < self::POPULAR_COUNT ? ['popular'] : [],
            ])->all();
    }

    /**
     * Replace the agency's package list with $selection (kept rows keep their overrides).
     *
     * @param  list<array{id: int, featured?: bool, visible?: bool, price?: ?float, collections?: list<string>}>  $selection  in display order
     */
    public function sync(Agency $agency, array $selection): void
    {
        $validIds = TravelPackage::query()
            ->where('status', PackageStatus::Published)
            ->whereIn('id', array_column($selection, 'id'))
            ->pluck('id')->all();

        $existing = AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())->get()->keyBy('travel_package_id');

        $kept = [];

        foreach (array_values($selection) as $order => $row) {
            $packageId = (int) $row['id'];

            if (! in_array($packageId, $validIds, true) || in_array($packageId, $kept, true)) {
                continue;
            }

            $assignment = $existing->get($packageId) ?? new AgencyPackage(['agency_id' => $agency->getKey(), 'travel_package_id' => $packageId]);
            $assignment->fill([
                'is_featured' => (bool) ($row['featured'] ?? false),
                'is_visible' => (bool) ($row['visible'] ?? true),
                'sort_order' => $order,
                'collections' => array_values(array_unique($row['collections'] ?? [])),
            ])->save();

            if (array_key_exists('price', $row)) {
                $this->setPriceOverride($assignment, $row['price']);
            }

            $kept[] = $packageId;
        }

        AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->whereNotIn('travel_package_id', $kept)
            ->delete();

        $agency->touchContent();
    }

    public function setPriceOverride(AgencyPackage $assignment, float|int|string|null $price): void
    {
        $override = AgencyPackageOverride::query()->withoutGlobalScopes()
            ->firstOrNew(['agency_package_id' => $assignment->getKey()], ['agency_id' => $assignment->agency_id]);

        $override->price = ($price === null || $price === '') ? null : round((float) $price, 2);

        if ($override->exists && $override->isEmpty()) {
            $override->delete();

            return;
        }

        if (! $override->isEmpty()) {
            $override->agency_id = $assignment->agency_id;
            $override->save();
        }
    }

    /**
     * Add published master packages to the end of the agency's list. Packages that are already
     * assigned, unpublished or unknown are skipped. Returns the number of new assignments.
     *
     * @param  list<int>  $packageIds  in the order they should appear
     */
    public function assign(Agency $agency, array $packageIds): int
    {
        $packageIds = array_values(array_unique(array_map('intval', $packageIds)));

        if ($packageIds === []) {
            return 0;
        }

        $packages = TravelPackage::query()
            ->where('status', PackageStatus::Published)
            ->whereIn('id', $packageIds)
            ->get(['id', 'is_featured'])->keyBy('id');

        $assigned = AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())->pluck('travel_package_id')->all();

        $order = (int) AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())->max('sort_order');
        $order = $assigned === [] ? 0 : $order + 1;

        $added = 0;

        foreach ($packageIds as $packageId) {
            $package = $packages->get($packageId);

            if ($package === null || in_array($packageId, $assigned, true)) {
                continue;
            }

            AgencyPackage::create([
                'agency_id' => $agency->getKey(),
                'travel_package_id' => $packageId,
                'is_visible' => true,
                'is_featured' => (bool) $package->is_featured,
                'sort_order' => $order++,
                'collections' => [],
            ]);

            $added++;
        }

        if ($added > 0) {
            $agency->touchContent();
        }

        return $added;
    }

    /** Remove a package from the agency website (its overrides go with it; the master package is untouched). */
    public function unassign(AgencyPackage $assignment): void
    {
        $agency = $assignment->agency()->first();

        $assignment->delete();

        $agency?->touchContent();
    }

    /**
     * Persist a new display order. Ids that do not belong to the agency are ignored;
     * assignments missing from $assignmentIds keep their relative order after the listed ones.
     *
     * @param  list<int>  $assignmentIds
     */
    public function reorder(Agency $agency, array $assignmentIds): void
    {
        $existing = AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->orderBy('sort_order')->orderBy('id')
            ->pluck('id')->all();

        $listed = array_values(array_intersect(array_unique(array_map('intval', $assignmentIds)), $existing));
        $ordered = [...$listed, ...array_values(array_diff($existing, $listed))];

        foreach ($ordered as $position => $id) {
            AgencyPackage::query()->withoutGlobalScopes()
                ->where('agency_id', $agency->getKey())->whereKey($id)
                ->update(['sort_order' => $position]);
        }

        $agency->touchContent();
    }

    /**
     * Update the per-agency presentation flags of one assignment.
     *
     * @param  array{is_visible?: bool, is_featured?: bool, collections?: list<string>}  $attributes
     */
    public function updateAssignment(AgencyPackage $assignment, array $attributes): void
    {
        if (array_key_exists('collections', $attributes)) {
            $attributes['collections'] = array_values(array_unique((array) $attributes['collections']));
        }

        $assignment->fill(array_intersect_key($attributes, array_flip(['is_visible', 'is_featured', 'collections'])))->save();

        $assignment->agency()->first()?->touchContent();
    }

    /**
     * Write the sparse override row of an assignment. Only keys present in $values are touched;
     * NULL or an empty string means "inherit the master value". A row without any override is deleted.
     *
     * @param  array<string, mixed>  $values  subset of AgencyPackageOverride::FIELDS
     */
    public function saveOverride(AgencyPackage $assignment, array $values): ?AgencyPackageOverride
    {
        $override = AgencyPackageOverride::query()->withoutGlobalScopes()
            ->firstOrNew(['agency_package_id' => $assignment->getKey()]);
        $override->agency_id = $assignment->agency_id;

        foreach (AgencyPackageOverride::FIELDS as $field) {
            if (! array_key_exists($field, $values)) {
                continue;
            }

            $value = $values[$field];

            if (is_string($value)) {
                $value = trim($value);
            }

            $override->{$field} = match (true) {
                $value === null, $value === '' => null,
                $field === 'price' => round((float) $value, 2),
                $field === 'cover_media_id' => (int) $value,
                $field === 'currency' => strtoupper((string) $value),
                default => (string) $value,
            };
        }

        if ($override->isEmpty()) {
            if ($override->exists) {
                $override->delete();
            }

            $override = null;
        } else {
            $override->save();
        }

        $assignment->unsetRelation('override');
        $assignment->agency()->first()?->touchContent();

        return $override;
    }

    /**
     * Reset overrides back to the master package: every field, or only the listed ones.
     *
     * @param  list<string>|null  $fields
     */
    public function resetOverride(AgencyPackage $assignment, ?array $fields = null): void
    {
        $fields = $fields === null
            ? AgencyPackageOverride::FIELDS
            : array_values(array_intersect($fields, AgencyPackageOverride::FIELDS));

        $this->saveOverride($assignment, array_fill_keys($fields, null));
    }
}
