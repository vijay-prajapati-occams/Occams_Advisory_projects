<?php

namespace App\Http\Requests\Admin\Catalog;

use App\Actions\Catalog\UniqueSlug;
use App\Enums\DestinationType;
use App\Models\Destination;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveDestinationRequest extends CatalogRequest
{
    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        $this->merge(['slug' => filled($slug) ? Str::lower(trim((string) $slug)) : null]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Destination|null $destination */
        $destination = $this->route('destination');
        $countryId = (int) $this->input('country_id');

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:'.self::SLUG_PATTERN, Rule::unique('destinations', 'slug')->ignore($destination?->id)],
            'type' => ['required', Rule::enum(DestinationType::class)],
            'country_id' => ['required', 'integer', Rule::exists('countries', 'id')],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')->where('country_id', $countryId)],
            'parent_id' => ['nullable', 'integer', Rule::exists('destinations', 'id')->whereNull('deleted_at'), $this->noCycle($destination)],
            'tagline' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:20000'],
            'best_time' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'hero_media_id' => ['nullable', 'integer', self::sharedImage()],
            'card_media_id' => ['nullable', 'integer', self::sharedImage()],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** A destination cannot sit underneath itself or one of its own descendants. */
    private function noCycle(?Destination $destination): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($destination): void {
            if ($destination === null) {
                return;
            }

            $cursor = (int) $value;
            $guard = 0;

            while ($cursor && $guard++ < 50) {
                if ($cursor === $destination->id) {
                    $fail('A destination cannot be placed under itself or one of its own sub-destinations.');

                    return;
                }

                $cursor = (int) Destination::query()->whereKey($cursor)->value('parent_id');
            }
        };
    }

    public function attributes(): array
    {
        return [
            'country_id' => 'country', 'region_id' => 'region', 'parent_id' => 'parent destination',
            'hero_media_id' => 'hero image', 'card_media_id' => 'card image', 'best_time' => 'best time to visit',
            'seo_title' => 'SEO title', 'seo_description' => 'SEO description',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'Use lowercase letters, numbers and single hyphens only (e.g. phuket-island).',
            'slug.unique' => 'Another destination already uses this URL slug.',
            'region_id.exists' => 'Choose a region that belongs to the selected country.',
            'latitude.between' => 'Latitude must be between -90 and 90.',
            'longitude.between' => 'Longitude must be between -180 and 180.',
            'latitude.required_with' => 'Enter a latitude as well, or clear the longitude.',
            'longitude.required_with' => 'Enter a longitude as well, or clear the latitude.',
            'hero_media_id.exists' => 'Choose an image from the shared media library.',
            'card_media_id.exists' => 'Choose an image from the shared media library.',
        ];
    }

    /** @return array<string, mixed> */
    public function payload(): array
    {
        $data = $this->validated();
        /** @var Destination|null $destination */
        $destination = $this->route('destination');
        $name = (string) self::text($data['name']);

        return [
            'name' => $name,
            'slug' => $data['slug'] ?? UniqueSlug::make(Destination::class, $name, $destination?->id),
            'type' => $data['type'],
            'country_id' => (int) $data['country_id'],
            'region_id' => isset($data['region_id']) ? (int) $data['region_id'] : null,
            'parent_id' => isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            'tagline' => self::text($data['tagline'] ?? null),
            'summary' => self::text($data['summary'] ?? null),
            'description' => self::text($data['description'] ?? null),
            'best_time' => self::text($data['best_time'] ?? null),
            'latitude' => filled($data['latitude'] ?? null) ? round((float) $data['latitude'], 6) : null,
            'longitude' => filled($data['longitude'] ?? null) ? round((float) $data['longitude'], 6) : null,
            'hero_media_id' => $data['hero_media_id'] ?? null,
            'card_media_id' => $data['card_media_id'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'seo_title' => self::text($data['seo_title'] ?? null),
            'seo_description' => self::text($data['seo_description'] ?? null),
        ];
    }
}
