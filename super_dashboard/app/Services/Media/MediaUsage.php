<?php

namespace App\Services\Media;

use App\Models\MediaAsset;
use Illuminate\Support\Facades\DB;

/**
 * Finds every place a media asset is referenced, so files that are in use cannot be deleted by accident.
 */
class MediaUsage
{
    /** [table, column, human label] for every direct foreign key to media_assets. */
    private const array REFERENCES = [
        ['destinations', 'hero_media_id', 'Destination hero image'],
        ['destinations', 'card_media_id', 'Destination card image'],
        ['travel_packages', 'cover_media_id', 'Package cover image'],
        ['travel_packages', 'banner_media_id', 'Package banner'],
        ['package_media', 'media_asset_id', 'Package gallery'],
        ['agency_branding', 'logo_media_id', 'Agency logo'],
        ['agency_branding', 'logo_light_media_id', 'Agency logo (light)'],
        ['agency_branding', 'favicon_media_id', 'Agency favicon'],
        ['agency_settings', 'og_media_id', 'Agency social sharing image'],
        ['agency_package_overrides', 'cover_media_id', 'Agency package image override'],
        ['website_pages', 'og_media_id', 'Page social sharing image'],
        ['page_section_media', 'media_asset_id', 'Page section'],
    ];

    /** @return list<array{label: string, count: int}> */
    public function for(MediaAsset $asset): array
    {
        $usage = [];

        foreach (self::REFERENCES as [$table, $column, $label]) {
            $count = DB::table($table)->where($column, $asset->getKey())->count();

            if ($count > 0) {
                $usage[] = ['label' => $label, 'count' => $count];
            }
        }

        return $usage;
    }

    public function isInUse(MediaAsset $asset): bool
    {
        return $this->for($asset) !== [];
    }

    /**
     * Restrict a media_assets query to assets that are (or are not) referenced anywhere.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<MediaAsset>  $query
     */
    public function constrain(\Illuminate\Database\Eloquent\Builder $query, bool $inUse): void
    {
        $query->where(function ($outer) use ($inUse): void {
            foreach (self::REFERENCES as [$table, $column]) {
                $exists = fn ($sub) => $sub->selectRaw('1')->from($table)->whereColumn("$table.$column", 'media_assets.id');

                $inUse ? $outer->orWhereExists($exists) : $outer->whereNotExists($exists);
            }
        });
    }

    /**
     * Every individual place an asset is used, named, so an editor knows exactly what would break.
     *
     * @return list<array{label: string, where: string, agency: ?string}>
     */
    public function details(MediaAsset $asset, int $limit = 60): array
    {
        $id = $asset->getKey();
        $rows = [];

        $add = function (string $label, iterable $items) use (&$rows): void {
            foreach ($items as $item) {
                $rows[] = ['label' => $label, 'where' => (string) ($item->where ?? '—'), 'agency' => $item->agency ?? null];
            }
        };

        $add('Destination hero image', DB::table('destinations')->where('hero_media_id', $id)->get(['name as where']));
        $add('Destination card image', DB::table('destinations')->where('card_media_id', $id)->get(['name as where']));
        $add('Package cover image', DB::table('travel_packages')->where('cover_media_id', $id)->get(['title as where']));
        $add('Package banner', DB::table('travel_packages')->where('banner_media_id', $id)->get(['title as where']));
        $add('Package gallery', DB::table('package_media')->join('travel_packages', 'travel_packages.id', '=', 'package_media.travel_package_id')
            ->where('package_media.media_asset_id', $id)->distinct()->get(['travel_packages.title as where']));

        foreach ([['logo_media_id', 'Agency logo'], ['logo_light_media_id', 'Agency logo (light)'], ['favicon_media_id', 'Agency favicon']] as [$column, $label]) {
            $add($label, DB::table('agency_branding')->join('agencies', 'agencies.id', '=', 'agency_branding.agency_id')
                ->where("agency_branding.$column", $id)->get(['agencies.name as where', 'agencies.name as agency']));
        }

        $add('Agency social sharing image', DB::table('agency_settings')->join('agencies', 'agencies.id', '=', 'agency_settings.agency_id')
            ->where('agency_settings.og_media_id', $id)->get(['agencies.name as where', 'agencies.name as agency']));

        $add('Agency package image override', DB::table('agency_package_overrides')
            ->join('agencies', 'agencies.id', '=', 'agency_package_overrides.agency_id')
            ->join('agency_packages', 'agency_packages.id', '=', 'agency_package_overrides.agency_package_id')
            ->join('travel_packages', 'travel_packages.id', '=', 'agency_packages.travel_package_id')
            ->where('agency_package_overrides.cover_media_id', $id)->get(['travel_packages.title as where', 'agencies.name as agency']));

        $add('Page social sharing image', DB::table('website_pages')->join('agencies', 'agencies.id', '=', 'website_pages.agency_id')
            ->where('website_pages.og_media_id', $id)->get(['website_pages.title as where', 'agencies.name as agency']));

        $add('Page section', DB::table('page_section_media')
            ->join('page_sections', 'page_sections.id', '=', 'page_section_media.page_section_id')
            ->join('website_pages', 'website_pages.id', '=', 'page_sections.website_page_id')
            ->join('agencies', 'agencies.id', '=', 'page_sections.agency_id')
            ->where('page_section_media.media_asset_id', $id)
            ->get([DB::raw("website_pages.title || ' › ' || coalesce(page_sections.label, page_sections.type) as where"), 'agencies.name as agency']));

        return array_slice($rows, 0, $limit);
    }

    /**
     * Usage counts for many assets at once (media library grid).
     *
     * @param  list<int>  $ids
     * @return array<int, int>
     */
    public function counts(array $ids): array
    {
        $counts = array_fill_keys($ids, 0);

        if ($ids === []) {
            return $counts;
        }

        foreach (self::REFERENCES as [$table, $column]) {
            DB::table($table)->whereIn($column, $ids)
                ->selectRaw("$column as media_id, count(*) as aggregate")->groupBy($column)->get()
                ->each(function ($row) use (&$counts): void {
                    $counts[(int) $row->media_id] += (int) $row->aggregate;
                });
        }

        return $counts;
    }
}
