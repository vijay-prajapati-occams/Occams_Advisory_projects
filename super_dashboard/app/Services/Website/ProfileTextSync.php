<?php

namespace App\Services\Website;

use App\Models\Agency;
use App\Models\PageSection;
use App\Models\WebsitePage;

/**
 * Keeps generated copy in step with the agency profile.
 *
 * Starter content embeds the agency's name, tagline and short description (hero, banners, SEO
 * titles). When one of those is edited later, every exact occurrence of the OLD text is replaced
 * with the new one – in draft sections, published snapshots and SEO fields – so the admin does not
 * have to hunt for copies. Text the admin has since rewritten no longer matches and is left alone.
 */
class ProfileTextSync
{
    private const array FIELDS = ['name', 'tagline', 'short_description'];

    /** @param array<string, mixed> $original attribute values before the update */
    public function apply(Agency $agency, array $original): int
    {
        $replacements = [];

        foreach (self::FIELDS as $field) {
            $old = trim((string) ($original[$field] ?? ''));
            $new = trim((string) ($agency->{$field} ?? ''));

            // Very short strings are too likely to match unrelated text.
            if (mb_strlen($old) >= 4 && $new !== '' && $old !== $new) {
                $replacements[$old] = $new;
            }
        }

        if ($replacements === []) {
            return 0;
        }

        $changed = 0;
        $swap = fn (mixed $value) => is_string($value) ? strtr($value, $replacements) : $value;

        PageSection::query()->withoutGlobalScopes()->where('agency_id', $agency->id)->get()
            ->each(function (PageSection $section) use ($swap, &$changed): void {
                $data = $this->walk($section->data ?? [], $swap);
                if ($data !== $section->data) {
                    $section->forceFill(['data' => $data])->saveQuietly();
                    $changed++;
                }
            });

        WebsitePage::query()->withoutGlobalScopes()->where('agency_id', $agency->id)->get()
            ->each(function (WebsitePage $page) use ($swap, &$changed): void {
                $next = [
                    'published_sections' => $page->published_sections === null ? null : $this->walk($page->published_sections, $swap),
                    'seo_title' => $swap($page->seo_title),
                    'seo_description' => $swap($page->seo_description),
                ];
                if ($next['published_sections'] !== $page->published_sections || $next['seo_title'] !== $page->seo_title || $next['seo_description'] !== $page->seo_description) {
                    $page->forceFill($next)->saveQuietly();
                    $changed++;
                }
            });

        if ($settings = $agency->settings) {
            $settings->forceFill([
                'seo_title' => $swap($settings->seo_title),
                'seo_title_suffix' => $swap($settings->seo_title_suffix),
                'seo_description' => $swap($settings->seo_description),
            ])->saveQuietly();
        }

        return $changed;
    }

    private function walk(array $data, callable $swap): array
    {
        foreach ($data as $key => $value) {
            $data[$key] = is_array($value) ? $this->walk($value, $swap) : $swap($value);
        }

        return $data;
    }
}
