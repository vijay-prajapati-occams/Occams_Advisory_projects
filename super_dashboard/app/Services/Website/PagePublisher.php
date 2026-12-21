<?php

namespace App\Services\Website;

use App\Enums\PageStatus;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Sections\SectionRegistry;

/**
 * Draft → published workflow for pages. The page_sections rows are the working draft;
 * publishing freezes them into website_pages.published_sections, which is all the public site reads.
 */
class PagePublisher
{
    public function __construct(private readonly SectionRegistry $registry) {}

    public function publish(WebsitePage $page): WebsitePage
    {
        $sections = PageSection::query()->withoutGlobalScopes()
            ->where('website_page_id', $page->getKey())
            ->orderBy('sort_order')->orderBy('id')->get();

        $page->forceFill([
            'published_sections' => $sections->map->toSnapshot()->values()->all(),
            'status' => PageStatus::Published,
            'has_unpublished_changes' => false,
            'requires_review' => false,
            'published_at' => now(),
        ])->save();

        $page->agency?->touchContent();

        return $page;
    }

    public function unpublish(WebsitePage $page): WebsitePage
    {
        $page->forceFill(['status' => PageStatus::Draft])->save();
        $page->agency?->touchContent();

        return $page;
    }

    /** Throw away draft edits and restore the sections exactly as last published. */
    public function discardDraft(WebsitePage $page): void
    {
        PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->getKey())->delete();

        foreach (array_values($page->published_sections ?? []) as $order => $snapshot) {
            $this->createSection($page, $snapshot['type'], $snapshot['data'] ?? [], $order, $snapshot);
        }

        $page->forceFill(['has_unpublished_changes' => false])->save();
    }

    /** Create a draft section with schema defaults merged in, and keep media references in sync. */
    public function createSection(WebsitePage $page, string $type, array $data = [], ?int $order = null, array $attributes = []): PageSection
    {
        $definition = $this->registry->get($type);
        $clean = $definition->sanitize(array_merge($definition->defaults(), $data));

        $section = new PageSection([
            'agency_id' => $page->agency_id,
            'website_page_id' => $page->getKey(),
            'type' => $type,
            'label' => $attributes['label'] ?? null,
            'variant' => $attributes['variant'] ?? null,
            'data' => $clean,
            'is_visible' => $attributes['is_visible'] ?? true,
            'hide_on_mobile' => $attributes['hide_on_mobile'] ?? false,
            'hide_on_desktop' => $attributes['hide_on_desktop'] ?? false,
            'sort_order' => $order ?? ((int) PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->getKey())->max('sort_order') + 1),
        ]);
        $section->save();

        $this->syncMedia($section);

        return $section;
    }

    public function syncMedia(PageSection $section): void
    {
        $ids = $this->registry->get($section->type)->mediaIds($section->data ?? []);

        $existing = \App\Models\MediaAsset::query()->withoutGlobalScopes()->whereIn('id', $ids)->pluck('id')->all();

        $section->mediaAssets()->sync($existing);
    }

    public function markDirty(WebsitePage $page): void
    {
        if (! $page->has_unpublished_changes) {
            $page->forceFill(['has_unpublished_changes' => true])->saveQuietly();
        }
    }
}
