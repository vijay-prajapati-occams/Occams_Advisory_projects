<?php

namespace App\Http\Controllers\Admin\Content;

use App\Models\Agency;
use App\Models\AgencyPackage;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Sections\SectionRegistry;

/** Consistent page / section shapes for the content modules' dashboard screens. */
final class ContentPresenter
{
    /**
     * Expects $agency->primaryDomain loaded (AgencyPresenter::summary does that) and, for the social image, $page->ogMedia.
     *
     * @return array<string, mixed>
     */
    public static function page(Agency $agency, WebsitePage $page): array
    {
        return [
            'id' => $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'path' => $page->path(),
            'type' => $page->type->value,
            'type_label' => $page->type->label(),
            'status' => $page->status->value,
            'is_system' => $page->is_system,
            'is_home' => $page->isHome(),
            'show_in_sitemap' => $page->show_in_sitemap,
            'seo_title' => $page->seo_title,
            'seo_description' => $page->seo_description,
            'seo_robots' => $page->seo_robots,
            'og_media_id' => $page->og_media_id,
            'og_media' => $page->og_media_id ? $page->ogMedia?->toSummary() : null,
            'published_at' => $page->published_at?->toIso8601String(),
            'updated_at' => $page->updated_at?->toIso8601String(),
            ...self::draftState($page),
            'builder_url' => self::builderUrl($agency, $page),
            'preview_url' => route('admin.agencies.preview', array_filter(['agency' => $agency->id, 'path' => $page->slug], fn ($v) => $v !== '')),
            // Only a published page of a published website has a public address.
            'live_url' => $agency->isPublished() && $page->isPublished() ? $agency->url($page->path()) : null,
        ];
    }

    /**
     * The flags the builder needs to refresh after every draft edit.
     *
     * @return array<string, mixed>
     */
    public static function draftState(WebsitePage $page): array
    {
        return [
            'status' => $page->status->value,
            'requires_review' => $page->requires_review,
            'has_unpublished_changes' => $page->has_unpublished_changes,
            'has_snapshot' => $page->hasPublishedSnapshot(),
            'can_discard' => $page->canDiscardDraft(),
        ];
    }

    public static function builderUrl(Agency $agency, WebsitePage $page): string
    {
        return $page->isHome()
            ? route('admin.agencies.builder.home', $agency->id)
            : route('admin.agencies.pages.builder', [$agency->id, $page->id]);
    }

    /**
     * A draft section with its data normalised against the current schema (like the renderer does).
     *
     * @return array<string, mixed>
     */
    public static function section(PageSection $section, SectionRegistry $registry): array
    {
        $definition = $registry->get($section->type);

        return [
            'id' => $section->id,
            'type' => $section->type->value,
            'label' => $section->label,
            'data' => array_merge($definition->defaults(), $section->data ?? []),
            'is_visible' => $section->is_visible,
            'hide_on_mobile' => $section->hide_on_mobile,
            'hide_on_desktop' => $section->hide_on_desktop,
            // Matches the id PageComposer gives the rendered section, so the preview can scroll to it.
            'dom_id' => 'section-'.$section->type->value.'-'.$section->id,
        ];
    }

    /**
     * Picker summaries of every image the given sections reference, keyed by media id.
     * Only assets the agency may use are returned.
     *
     * @param  iterable<PageSection>  $sections
     * @return array<int, array<string, mixed>>
     */
    public static function media(Agency $agency, iterable $sections, SectionRegistry $registry): array
    {
        $ids = [];

        foreach ($sections as $section) {
            $ids = [...$ids, ...$registry->get($section->type)->mediaIds($section->data ?? [])];
        }

        if ($ids === []) {
            return [];
        }

        return MediaAsset::query()->usableBy($agency)->whereIn('id', array_unique($ids))->get()
            ->mapWithKeys(fn (MediaAsset $asset) => [$asset->id => $asset->toSummary()])->all();
    }

    /**
     * The agency's ASSIGNED packages for "hand-picked packages" fields (value = travel_packages.id).
     *
     * @return list<array<string, mixed>>
     */
    public static function packageOptions(Agency $agency): array
    {
        return AgencyPackage::query()->withoutGlobalScopes()
            ->where('agency_id', $agency->getKey())
            ->with(['package.destination:id,name', 'package.coverMedia', 'override.coverMedia'])
            ->orderBy('sort_order')->orderBy('id')->get()
            ->filter(fn (AgencyPackage $assignment) => $assignment->package !== null)
            ->map(fn (AgencyPackage $assignment) => [
                'id' => $assignment->travel_package_id,
                'label' => $assignment->override?->title ?? $assignment->package->title,
                'sublabel' => implode(' · ', array_filter([
                    $assignment->package->destination?->name,
                    $assignment->package->duration_days ? $assignment->package->duration_days.' days' : null,
                ])),
                'thumb' => ($assignment->override?->coverMedia ?? $assignment->package->coverMedia)?->thumbUrl(),
                // Hidden assignments and unpublished master packages never render on the site.
                'available' => $assignment->is_visible && $assignment->package->status->value === 'published',
            ])->values()->all();
    }

    /**
     * The agency's assigned destinations (value = destinations.id).
     *
     * @return list<array<string, mixed>>
     */
    public static function destinationOptions(Agency $agency): array
    {
        return $agency->destinations()->with('cardMedia', 'heroMedia')->get()
            ->map(fn (Destination $destination) => [
                'id' => $destination->id,
                'label' => $destination->displayName(),
                'sublabel' => null,
                'thumb' => $destination->image()?->thumbUrl(),
                'available' => (bool) $destination->is_active,
            ])->values()->all();
    }
}
