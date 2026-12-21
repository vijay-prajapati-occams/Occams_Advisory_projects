<?php

namespace App\Actions\Content;

use App\Enums\PageStatus;
use App\Enums\PageType;
use App\Models\Agency;
use App\Models\NavigationItem;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Services\AuditLogger;
use App\Services\Website\PagePublisher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Lifecycle of an agency's pages: create custom pages, duplicate, delete.
 * New and duplicated pages always start as drafts – nothing goes live without an explicit Publish.
 */
class PageManager
{
    /** Paths owned by the platform or the public site engine; a page can never take them. */
    public const array RESERVED_SLUGS = [
        'admin', 'login', 'logout', 'packages', 'inquiry', 'sitemap.xml', 'robots.txt', 'storage', 'build', 'up', 'api',
    ];

    public const string SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    public function __construct(
        private readonly PagePublisher $publisher,
        private readonly AuditLogger $audit,
    ) {}

    public static function isReserved(string $slug): bool
    {
        $slug = mb_strtolower(trim($slug, " \t\n\r\0\x0B/"));

        return in_array($slug, self::RESERVED_SLUGS, true)
            || in_array(Str::before($slug, '.'), ['sitemap', 'robots'], true);
    }

    /** A custom content page with one starter text section, as a draft. */
    public function create(Agency $agency, string $title, string $slug): WebsitePage
    {
        return DB::transaction(function () use ($agency, $title, $slug): WebsitePage {
            $page = WebsitePage::create([
                'agency_id' => $agency->getKey(),
                'type' => PageType::Custom,
                'title' => $title,
                'slug' => $slug,
                'status' => PageStatus::Draft,
                'is_system' => false,
                'requires_review' => false,
                'show_in_sitemap' => true,
                'sort_order' => $this->nextSortOrder($agency),
            ]);

            $this->publisher->createSection($page, 'rich_text', ['heading' => $title, 'width' => 'narrow']);

            $this->audit->record('page.created', "Page \"{$page->title}\" was created", $page, $agency);

            return $page;
        });
    }

    /** Copies the DRAFT sections into a new custom page with a fresh slug. The copy is never published. */
    public function duplicate(Agency $agency, WebsitePage $page): WebsitePage
    {
        return DB::transaction(function () use ($agency, $page): WebsitePage {
            $copy = WebsitePage::create([
                'agency_id' => $agency->getKey(),
                'type' => PageType::Custom,
                'title' => Str::limit($page->title, 110, '').' (copy)',
                'slug' => $this->uniqueSlug($agency, ($page->slug === '' ? 'home' : $page->slug).'-copy'),
                'status' => PageStatus::Draft,
                'is_system' => false,
                // A copied legal placeholder is still a placeholder that needs a human review.
                'requires_review' => $page->requires_review,
                'show_in_sitemap' => $page->show_in_sitemap,
                'seo_title' => $page->seo_title,
                'seo_description' => $page->seo_description,
                'seo_robots' => $page->seo_robots,
                'og_media_id' => $page->og_media_id,
                'sort_order' => $this->nextSortOrder($agency),
            ]);

            $sections = PageSection::query()->withoutGlobalScopes()
                ->where('website_page_id', $page->getKey())->orderBy('sort_order')->orderBy('id')->get();

            foreach ($sections->values() as $order => $section) {
                $this->publisher->createSection($copy, $section->type->value, $section->data ?? [], $order, [
                    'label' => $section->label,
                    'variant' => $section->variant,
                    'is_visible' => $section->is_visible,
                    'hide_on_mobile' => $section->hide_on_mobile,
                    'hide_on_desktop' => $section->hide_on_desktop,
                ]);
            }

            $this->audit->record('page.duplicated', "Page \"{$page->title}\" was duplicated as \"{$copy->title}\"", $copy, $agency);

            return $copy;
        });
    }

    /**
     * Soft-deletes a custom page. Its slug is released for reuse and menu links to it are removed,
     * so the live site never keeps a link to a page that no longer exists.
     */
    public function delete(Agency $agency, WebsitePage $page): void
    {
        if (! $page->isDeletable()) {
            throw new \DomainException('System pages are part of every website and cannot be deleted.');
        }

        DB::transaction(function () use ($agency, $page): void {
            NavigationItem::query()->withoutGlobalScopes()
                ->where('agency_id', $agency->getKey())->where('website_page_id', $page->getKey())->delete();

            $page->forceFill([
                'status' => PageStatus::Draft,
                'slug' => Str::limit($page->slug, 200, '').'-deleted-'.$page->getKey(),
            ])->save();
            $page->delete();

            $this->audit->record('page.deleted', "Page \"{$page->title}\" was deleted", $page, $agency);
        });

        $agency->touchContent();
    }

    /** "about-copy", "about-copy-2", … – unique among ALL of the agency's pages (the DB index includes deleted rows). */
    public function uniqueSlug(Agency $agency, string $base): string
    {
        $base = Str::limit(Str::slug($base) ?: 'page', 70, '');
        $taken = WebsitePage::query()->withoutGlobalScopes()->where('agency_id', $agency->getKey())
            ->where('slug', 'like', $base.'%')->pluck('slug')->flip();

        $slug = $base;
        for ($i = 2; $taken->has($slug) || self::isReserved($slug); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    private function nextSortOrder(Agency $agency): int
    {
        return (int) WebsitePage::query()->withoutGlobalScopes()->where('agency_id', $agency->getKey())->max('sort_order') + 1;
    }
}
