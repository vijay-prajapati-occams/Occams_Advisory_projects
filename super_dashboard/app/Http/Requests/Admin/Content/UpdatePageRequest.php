<?php

namespace App\Http\Requests\Admin\Content;

use App\Models\AgencySettings;
use App\Models\MediaAsset;
use App\Models\WebsitePage;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Page settings (title, address, sitemap and SEO). These are not part of the section draft:
 * they apply to the live page as soon as they are saved.
 */
class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('agency', [$this->route('agency'), 'content.manage']);
    }

    protected function prepareForValidation(): void
    {
        $merge = ['title' => trim(strip_tags((string) $this->input('title')))];

        if ($this->has('slug')) {
            $merge['slug'] = mb_strtolower(trim((string) $this->input('slug'), '/ '));
        }

        $this->merge($merge);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $agency = $this->route('agency');
        /** @var WebsitePage $page */
        $page = $this->route('page');

        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            // System pages keep the address the site engine and menus rely on.
            'slug' => $page->is_system ? ['exclude'] : StorePageRequest::slugRules($agency->getKey(), $page->getKey()),
            'show_in_sitemap' => ['required', 'boolean'],
            ...self::seoRules($agency->getKey()),
        ];
    }

    /**
     * Per-page SEO fields (also used by the SEO Manager's inline editor).
     *
     * @return array<string, mixed>
     */
    public static function seoRules(int $agencyId, bool $withImage = true): array
    {
        $rules = [
            'seo_title' => ['nullable', 'string', 'max:120'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'seo_robots' => ['nullable', 'string', Rule::in(array_keys(AgencySettings::ROBOTS_OPTIONS))],
        ];

        if ($withImage) {
            $rules['og_media_id'] = ['nullable', 'integer', self::usableImage($agencyId)];
        }

        return $rules;
    }

    /** The image must be one this agency may use: its own upload or a shared library file. */
    public static function usableImage(int $agencyId): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($agencyId): void {
            if (! MediaAsset::query()->usableBy($agencyId)->where('kind', 'image')->whereKey((int) $value)->exists()) {
                $fail('This image is not available in the media library of this website.');
            }
        };
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return StorePageRequest::slugMessages();
    }

    /** Validated data with markup stripped and blanks normalised to NULL. */
    public function settings(): array
    {
        return self::clean($this->validated());
    }

    public static function clean(array $data): array
    {
        foreach (['seo_title', 'seo_description'] as $key) {
            if (array_key_exists($key, $data)) {
                $value = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $data[$key])));
                $data[$key] = $value === '' ? null : $value;
            }
        }

        if (array_key_exists('seo_robots', $data)) {
            $data['seo_robots'] = $data['seo_robots'] ?: null;
        }

        return $data;
    }
}
