<?php

namespace App\Actions\Content;

use App\Models\Agency;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Services\Website\PagePublisher;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Every edit the page builder can make to a page's DRAFT sections.
 * Nothing here touches the published snapshot: each change only marks the page as having
 * unpublished changes, and visitors keep seeing the last published version until Publish.
 */
class SectionEditor
{
    public const int MAX_SECTIONS = 40;

    public function __construct(
        private readonly PagePublisher $publisher,
        private readonly SectionDataValidator $validator,
    ) {}

    /** Add a section filled with its schema defaults, at the end or right after another section. */
    public function add(WebsitePage $page, string $type, ?int $afterId = null): PageSection
    {
        if ($this->query($page)->count() >= self::MAX_SECTIONS) {
            throw ValidationException::withMessages(['type' => 'A page can have at most '.self::MAX_SECTIONS.' sections. Remove one before adding another.']);
        }

        return DB::transaction(function () use ($page, $type, $afterId): PageSection {
            $section = $this->publisher->createSection($page, $type);
            $this->placeAfter($page, $section, $afterId);
            $this->publisher->markDirty($page);

            return $section->refresh();
        });
    }

    /**
     * Replace a section's content. The payload is validated against the section schema and sanitised.
     *
     * @throws ValidationException keyed by field path, e.g. "data.slides.0.cta_url"
     */
    public function update(Agency $agency, WebsitePage $page, PageSection $section, mixed $data): PageSection
    {
        $clean = $this->validator->validate($agency, $section->type, $data);

        // Saving without changing anything must not flag the page as having unpublished changes.
        if ($this->canonical($clean) === $this->canonical($section->data ?? [])) {
            return $section;
        }

        return DB::transaction(function () use ($page, $section, $clean): PageSection {
            $section->forceFill(['data' => $clean])->save();
            $this->publisher->syncMedia($section);
            $this->publisher->markDirty($page);

            return $section;
        });
    }

    /** Key-order independent form (jsonb does not preserve key order). */
    private function canonical(array $data): string
    {
        $sort = function (array &$value) use (&$sort): void {
            ksort($value);
            foreach ($value as &$item) {
                if (is_array($item)) {
                    $sort($item);
                }
            }
        };
        $sort($data);

        return json_encode($data);
    }

    /**
     * Editor-facing label and visibility switches.
     *
     * @param  array{label?: ?string, is_visible?: bool, hide_on_mobile?: bool, hide_on_desktop?: bool}  $attributes
     */
    public function settings(WebsitePage $page, PageSection $section, array $attributes): PageSection
    {
        if (array_key_exists('label', $attributes)) {
            $label = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $attributes['label'])));
            $section->label = $label === '' ? null : $label;
        }

        foreach (['is_visible', 'hide_on_mobile', 'hide_on_desktop'] as $flag) {
            if (array_key_exists($flag, $attributes)) {
                $section->{$flag} = (bool) $attributes[$flag];
            }
        }

        if ($section->isDirty()) {
            $section->save();
            $this->publisher->markDirty($page);
        }

        return $section;
    }

    /**
     * @param  list<int>  $ids  every section id of the page, in the new order
     *
     * @throws ValidationException when the list is not exactly the page's sections
     */
    public function reorder(WebsitePage $page, array $ids): void
    {
        $ids = array_values(array_map('intval', $ids));
        $current = $this->query($page)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();

        if (count($ids) !== count(array_unique($ids)) || array_diff($ids, $current) !== [] || array_diff($current, $ids) !== []) {
            throw ValidationException::withMessages(['ids' => 'The section list is out of date. Reload the page and try again.']);
        }

        if ($ids === $current) {
            return;
        }

        DB::transaction(function () use ($page, $ids): void {
            $this->applyOrder($page, $ids);
            $this->publisher->markDirty($page);
        });
    }

    /** Copy a section (content, variant and visibility) and place the copy right below the original. */
    public function duplicate(WebsitePage $page, PageSection $section): PageSection
    {
        if ($this->query($page)->count() >= self::MAX_SECTIONS) {
            throw ValidationException::withMessages(['section' => 'A page can have at most '.self::MAX_SECTIONS.' sections.']);
        }

        return DB::transaction(function () use ($page, $section): PageSection {
            $copy = $this->publisher->createSection($page, $section->type->value, $section->data ?? [], null, [
                'label' => mb_substr(($section->label ?: $section->type->label()).' (copy)', 0, 120),
                'variant' => $section->variant,
                'is_visible' => $section->is_visible,
                'hide_on_mobile' => $section->hide_on_mobile,
                'hide_on_desktop' => $section->hide_on_desktop,
            ]);

            $this->placeAfter($page, $copy, $section->id);
            $this->publisher->markDirty($page);

            return $copy->refresh();
        });
    }

    public function delete(WebsitePage $page, PageSection $section): void
    {
        DB::transaction(function () use ($page, $section): void {
            $section->delete();
            $this->applyOrder($page, $this->query($page)->orderBy('sort_order')->orderBy('id')->pluck('id')->all());
            $this->publisher->markDirty($page);
        });
    }

    private function placeAfter(WebsitePage $page, PageSection $section, ?int $afterId): void
    {
        $ids = $this->query($page)->whereKeyNot($section->id)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $position = $afterId === null ? false : array_search($afterId, $ids, true);

        // Unknown / missing anchor: the new section goes to the end.
        array_splice($ids, $position === false ? count($ids) : $position + 1, 0, [$section->id]);

        $this->applyOrder($page, $ids);
    }

    /** @param list<int> $ids */
    private function applyOrder(WebsitePage $page, array $ids): void
    {
        foreach ($ids as $order => $id) {
            $this->query($page)->whereKey($id)->where('sort_order', '!=', $order)->update(['sort_order' => $order]);
        }
    }

    private function query(WebsitePage $page)
    {
        return PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->getKey());
    }
}
