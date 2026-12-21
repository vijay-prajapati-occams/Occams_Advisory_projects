<?php

namespace App\Http\Requests\Admin\Catalog;

use App\Actions\Catalog\UniqueSlug;
use App\Enums\PackageStatus;
use App\Enums\PricingType;
use App\Models\TravelPackage;
use App\Support\Money;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Create / update a master travel package (every field of the editor in one payload).
 */
class SavePackageRequest extends CatalogRequest
{
    public const array MEALS = ['breakfast', 'lunch', 'dinner'];

    protected function prepareForValidation(): void
    {
        // The slug field may be left empty (auto-generated from the title) and is always normalised to lower case.
        $slug = $this->input('slug');

        $this->merge([
            'slug' => filled($slug) ? Str::lower(trim((string) $slug)) : null,
            'currency' => Str::upper((string) $this->input('currency', 'USD')),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var TravelPackage|null $package */
        $package = $this->route('package');

        return [
            // Basics
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:'.self::SLUG_PATTERN, Rule::unique('travel_packages', 'slug')->ignore($package?->id)],
            'destination_id' => ['required', 'integer', Rule::exists('destinations', 'id')->whereNull('deleted_at')],
            'package_category_id' => ['nullable', 'integer', Rule::exists('package_categories', 'id')],
            'city' => ['nullable', 'string', 'max:120'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'duration_nights' => ['required', 'integer', 'min:0', 'max:365', 'lte:duration_days'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'highlights' => ['nullable', 'array', 'max:20'],
            'highlights.*' => ['string', 'max:160'],
            'starting_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'currency' => ['required', Rule::in(Money::CURRENCIES)],
            'pricing_type' => ['required', Rule::enum(PricingType::class)],
            'is_sample_pricing' => ['boolean'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::enum(PackageStatus::class)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000000'],

            // Images & video
            'cover_media_id' => ['nullable', 'integer', self::sharedImage()],
            'banner_media_id' => ['nullable', 'integer', self::sharedImage()],
            'gallery' => ['nullable', 'array', 'max:60'],
            'gallery.*.media_asset_id' => ['required', 'integer', 'distinct', self::sharedImage()],
            'gallery.*.caption' => ['nullable', 'string', 'max:500'],
            'gallery.*.alt_text' => ['nullable', 'string', 'max:500'],
            'video_url' => ['nullable', 'string', 'max:500', 'url:https', self::videoHost()],

            // Day-wise itinerary
            'itinerary' => ['nullable', 'array', 'max:90'],
            'itinerary.*.id' => ['nullable', 'integer'],
            'itinerary.*.day_number' => ['required', 'integer', 'min:1', 'max:365'],
            'itinerary.*.title' => ['required', 'string', 'max:200'],
            'itinerary.*.description' => ['nullable', 'string', 'max:6000'],
            'itinerary.*.activities' => ['nullable', 'array', 'max:20'],
            'itinerary.*.activities.*' => ['string', 'max:120'],
            'itinerary.*.hotel' => ['nullable', 'string', 'max:200'],
            'itinerary.*.transfers' => ['nullable', 'string', 'max:500'],
            'itinerary.*.meals' => ['nullable', 'array', 'max:3'],
            'itinerary.*.meals.*' => ['string', Rule::in(self::MEALS)],
            'itinerary.*.notes' => ['nullable', 'string', 'max:2000'],
            'itinerary.*.media' => ['nullable', 'array', 'max:12'],
            'itinerary.*.media.*.media_asset_id' => ['required', 'integer', self::sharedImage()],
            'itinerary.*.media.*.caption' => ['nullable', 'string', 'max:500'],
            'itinerary.*.media.*.alt_text' => ['nullable', 'string', 'max:500'],

            // Lists
            'inclusions' => ['nullable', 'array', 'max:60'],
            'inclusions.*' => ['nullable', 'string', 'max:500'],
            'exclusions' => ['nullable', 'array', 'max:60'],
            'exclusions.*' => ['nullable', 'string', 'max:500'],

            // Accommodation options
            'accommodation' => ['nullable', 'array', 'max:30'],
            'accommodation.*.name' => ['required', 'string', 'max:160'],
            'accommodation.*.category' => ['nullable', 'string', 'max:80'],
            'accommodation.*.location' => ['nullable', 'string', 'max:160'],
            'accommodation.*.nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'accommodation.*.room_type' => ['nullable', 'string', 'max:120'],

            // Policies
            'transfers' => ['nullable', 'string', 'max:10000'],
            'visa_info' => ['nullable', 'string', 'max:10000'],
            'travel_notes' => ['nullable', 'string', 'max:10000'],
            'cancellation_policy' => ['nullable', 'string', 'max:10000'],
            'terms' => ['nullable', 'string', 'max:10000'],

            // FAQs
            'faqs' => ['nullable', 'array', 'max:40'],
            'faqs.*.question' => ['required', 'string', 'max:300'],
            'faqs.*.answer' => ['required', 'string', 'max:3000'],

            // Related packages & SEO
            'related_ids' => ['nullable', 'array', 'max:12'],
            'related_ids.*' => ['integer', 'distinct', Rule::exists('travel_packages', 'id')->whereNull('deleted_at'), Rule::notIn(array_filter([$package?->id]))],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** Only YouTube / Vimeo links (config media.video_hosts) may be embedded on agency websites. */
    public static function videoHost(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $host = Str::lower((string) parse_url((string) $value, PHP_URL_HOST));

            if (! in_array($host, (array) config('media.video_hosts'), true)) {
                $fail('Only YouTube or Vimeo video links can be used.');
            }
        };
    }

    public function attributes(): array
    {
        return [
            'destination_id' => 'destination',
            'package_category_id' => 'category',
            'duration_days' => 'days',
            'duration_nights' => 'nights',
            'cover_media_id' => 'cover image',
            'banner_media_id' => 'banner image',
            'gallery.*.media_asset_id' => 'gallery image',
            'gallery.*.caption' => 'caption',
            'gallery.*.alt_text' => 'alt text',
            'video_url' => 'video URL',
            'itinerary.*.day_number' => 'day number',
            'itinerary.*.title' => 'day title',
            'itinerary.*.description' => 'day description',
            'itinerary.*.hotel' => 'hotel',
            'itinerary.*.transfers' => 'transfers',
            'itinerary.*.notes' => 'notes',
            'itinerary.*.media.*.media_asset_id' => 'day image',
            'accommodation.*.name' => 'accommodation name',
            'accommodation.*.nights' => 'nights',
            'faqs.*.question' => 'question',
            'faqs.*.answer' => 'answer',
            'related_ids.*' => 'related package',
            'seo_title' => 'SEO title',
            'seo_description' => 'SEO description',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'Use lowercase letters, numbers and single hyphens only (e.g. dubai-city-break).',
            'slug.unique' => 'Another package already uses this URL slug.',
            'duration_nights.lte' => 'Nights cannot be more than the number of days.',
            'video_url.url' => 'Enter a full https:// link to a YouTube or Vimeo video.',
            'cover_media_id.exists' => 'Choose an image from the shared media library.',
            'banner_media_id.exists' => 'Choose an image from the shared media library.',
            'gallery.*.media_asset_id.exists' => 'Gallery images must come from the shared media library.',
            'itinerary.*.media.*.media_asset_id.exists' => 'Day images must come from the shared media library.',
            'related_ids.*.not_in' => 'A package cannot be related to itself.',
        ];
    }

    /**
     * Validated data, cleaned for persistence: plain text only, empty rows dropped, slug resolved.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $data = $this->validated();
        /** @var TravelPackage|null $package */
        $package = $this->route('package');

        $title = self::text($data['title']);

        $clean = [
            'title' => $title,
            'slug' => $data['slug'] ?? UniqueSlug::make(TravelPackage::class, (string) $title, $package?->id, max: 200),
            'destination_id' => (int) $data['destination_id'],
            'package_category_id' => isset($data['package_category_id']) ? (int) $data['package_category_id'] : null,
            'city' => self::text($data['city'] ?? null),
            'duration_days' => (int) $data['duration_days'],
            'duration_nights' => (int) $data['duration_nights'],
            'short_description' => self::text($data['short_description'] ?? null),
            'description' => self::text($data['description'] ?? null),
            'highlights' => self::lines($data['highlights'] ?? []),
            'starting_price' => filled($data['starting_price'] ?? null) ? round((float) $data['starting_price'], 2) : null,
            'currency' => $data['currency'],
            'pricing_type' => $data['pricing_type'],
            'is_sample_pricing' => (bool) ($data['is_sample_pricing'] ?? false),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'status' => $data['status'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'cover_media_id' => $data['cover_media_id'] ?? null,
            'banner_media_id' => $data['banner_media_id'] ?? null,
            'video_url' => filled($data['video_url'] ?? null) ? trim((string) $data['video_url']) : null,
            'transfers' => self::text($data['transfers'] ?? null),
            'visa_info' => self::text($data['visa_info'] ?? null),
            'travel_notes' => self::text($data['travel_notes'] ?? null),
            'cancellation_policy' => self::text($data['cancellation_policy'] ?? null),
            'terms' => self::text($data['terms'] ?? null),
            'seo_title' => self::text($data['seo_title'] ?? null),
            'seo_description' => self::text($data['seo_description'] ?? null),
            'inclusions' => self::lines($data['inclusions'] ?? []),
            'exclusions' => self::lines($data['exclusions'] ?? []),
            'related_ids' => array_values(array_map('intval', $data['related_ids'] ?? [])),
        ];

        $clean['gallery'] = collect($data['gallery'] ?? [])->map(fn (array $image) => self::galleryImage($image))->values()->all();

        $clean['itinerary'] = collect($data['itinerary'] ?? [])->map(fn (array $day) => [
            'id' => isset($day['id']) ? (int) $day['id'] : null,
            'day_number' => (int) $day['day_number'],
            'title' => self::text($day['title']) ?? 'Day '.$day['day_number'],
            'description' => self::text($day['description'] ?? null),
            'activities' => self::lines($day['activities'] ?? []),
            'hotel' => self::text($day['hotel'] ?? null),
            'transfers' => self::text($day['transfers'] ?? null),
            // Always stored in serving order, whatever order the boxes were ticked in.
            'meals' => array_values(array_intersect(self::MEALS, $day['meals'] ?? [])),
            'notes' => self::text($day['notes'] ?? null),
            'media' => collect($day['media'] ?? [])->map(fn (array $image) => self::galleryImage($image))->unique('media_asset_id')->values()->all(),
        ])->values()->all();

        $accommodation = collect($data['accommodation'] ?? [])->map(fn (array $stay) => [
            'name' => self::text($stay['name'] ?? null),
            'category' => self::text($stay['category'] ?? null),
            'location' => self::text($stay['location'] ?? null),
            'nights' => filled($stay['nights'] ?? null) ? (int) $stay['nights'] : null,
            'room_type' => self::text($stay['room_type'] ?? null),
        ])->filter(fn (array $stay) => $stay['name'] !== null)->values()->all();

        $faqs = collect($data['faqs'] ?? [])->map(fn (array $faq) => [
            'question' => self::text($faq['question'] ?? null),
            'answer' => self::text($faq['answer'] ?? null),
        ])->filter(fn (array $faq) => $faq['question'] !== null && $faq['answer'] !== null)->values()->all();

        $clean['accommodation'] = $accommodation ?: null;
        $clean['faqs'] = $faqs ?: null;
        $clean['highlights'] = $clean['highlights'] ?: null;

        return $clean;
    }

    /** @return array{media_asset_id: int, caption: ?string, alt_text: ?string} */
    private static function galleryImage(array $image): array
    {
        return [
            'media_asset_id' => (int) $image['media_asset_id'],
            'caption' => self::text($image['caption'] ?? null),
            'alt_text' => self::text($image['alt_text'] ?? null),
        ];
    }
}
