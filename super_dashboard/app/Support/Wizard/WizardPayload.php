<?php

namespace App\Support\Wizard;

use App\Actions\Agency\WebsiteBlueprint;
use App\Http\Requests\Admin\Agency\UpdateAgencyRequest;
use App\Models\Destination;
use App\Models\MediaAsset;
use App\Models\Theme;
use App\Models\WebsiteDraft;
use App\Sections\SectionRegistry;
use App\Themes\ThemeTokens;
use Illuminate\Validation\Rule;

/**
 * The "Create Website" wizard state: defaults, autosave clean-up, final validation
 * and conversion into a WebsiteBlueprint.
 */
final class WizardPayload
{
    /** @return array<string, mixed> */
    public static function defaults(): array
    {
        $theme = Theme::query()->where('is_active', true)->orderBy('sort_order')->first();

        return [
            'name' => '', 'slug' => '', 'tagline' => '', 'short_description' => '', 'about' => '',
            'email' => '', 'phone' => '', 'whatsapp' => '', 'address' => '', 'city' => '', 'state' => '', 'country' => '',
            'social_links' => ['facebook' => '', 'instagram' => '', 'youtube' => '', 'linkedin' => '', 'twitter' => '', 'tiktok' => ''],
            'business_hours' => [],
            'logo_media_id' => null, 'logo_light_media_id' => null, 'favicon_media_id' => null,
            'destination_ids' => [],
            'theme_id' => $theme?->id,
            'tokens' => ThemeTokens::resolve($theme?->default_tokens ?? [])->toArray(),
            'packages' => null,          // null = "suggested packages" (auto); a list once the user customises step 5
            'publish' => true,
            'is_demo' => true,
        ];
    }

    /**
     * Lenient rules for autosave: shapes and sizes only, so a half-filled form can always be saved.
     *
     * @return array<string, mixed>
     */
    public static function draftRules(): array
    {
        return [
            'step' => ['sometimes', 'integer', 'between:1,7'],
            'payload' => ['required', 'array'],
            'payload.name' => ['nullable', 'string', 'max:120'],
            'payload.slug' => ['nullable', 'string', 'max:60'],
            'payload.tagline' => ['nullable', 'string', 'max:160'],
            'payload.short_description' => ['nullable', 'string', 'max:600'],
            'payload.about' => ['nullable', 'string', 'max:6000'],
            'payload.email' => ['nullable', 'string', 'max:190'],
            'payload.phone' => ['nullable', 'string', 'max:40'],
            'payload.whatsapp' => ['nullable', 'string', 'max:40'],
            'payload.address' => ['nullable', 'string', 'max:500'],
            'payload.city' => ['nullable', 'string', 'max:120'],
            'payload.state' => ['nullable', 'string', 'max:120'],
            'payload.country' => ['nullable', 'string', 'max:120'],
            'payload.social_links' => ['nullable', 'array'],
            'payload.social_links.*' => ['nullable', 'string', 'max:300'],
            'payload.business_hours' => ['nullable', 'array', 'max:10'],
            'payload.business_hours.*.label' => ['nullable', 'string', 'max:80'],
            'payload.business_hours.*.value' => ['nullable', 'string', 'max:80'],
            'payload.logo_media_id' => ['nullable', 'integer'],
            'payload.logo_light_media_id' => ['nullable', 'integer'],
            'payload.favicon_media_id' => ['nullable', 'integer'],
            'payload.destination_ids' => ['nullable', 'array', 'max:30'],
            'payload.destination_ids.*' => ['integer'],
            'payload.theme_id' => ['nullable', 'integer'],
            'payload.tokens' => ['nullable', 'array'],
            'payload.tokens.*' => ['nullable', 'string', 'max:9'],
            'payload.packages' => ['nullable', 'array', 'max:300'],
            'payload.packages.*.id' => ['required', 'integer'],
            'payload.packages.*.featured' => ['nullable', 'boolean'],
            'payload.packages.*.price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'payload.packages.*.collections' => ['nullable', 'array'],
            'payload.packages.*.collections.*' => ['string', 'max:40'],
            'payload.publish' => ['nullable', 'boolean'],
            'payload.is_demo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Strict rules applied when the user presses "Generate my website".
     *
     * @return array<string, mixed>
     */
    public static function finalRules(): array
    {
        return [
            ...UpdateAgencyRequest::profileRules(),
            'slug' => ['nullable', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'logo_media_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'logo_light_media_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'favicon_media_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->whereNull('deleted_at')],
            'destination_ids' => ['required', 'array', 'min:1', 'max:30'],
            'destination_ids.*' => ['integer', 'distinct', Rule::exists('destinations', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'theme_id' => ['required', 'integer', Rule::exists('themes', 'id')->where('is_active', true)],
            ...ThemeTokens::rules('tokens'),
            'packages' => ['nullable', 'array', 'max:300'],
            'packages.*.id' => ['required', 'integer', 'distinct', Rule::exists('travel_packages', 'id')->where('status', 'published')->whereNull('deleted_at')],
            'packages.*.featured' => ['nullable', 'boolean'],
            'packages.*.price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'packages.*.collections' => ['nullable', 'array'],
            'packages.*.collections.*' => ['string', Rule::in(array_keys(SectionRegistry::PACKAGE_COLLECTIONS))],
            'publish' => ['boolean'],
            'is_demo' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public static function finalMessages(): array
    {
        return [
            'name.required' => 'Give the agency a name (step 1).',
            'destination_ids.required' => 'Choose at least one destination (step 2).',
            'destination_ids.min' => 'Choose at least one destination (step 2).',
            'theme_id.required' => 'Choose a theme (step 3).',
            'slug.regex' => 'The web address may only contain lowercase letters, numbers and hyphens.',
        ];
    }

    /** Keep only known keys and fill the gaps with defaults (autosave clean-up). */
    public static function clean(array $payload): array
    {
        $defaults = self::defaults();
        $clean = array_intersect_key($payload, $defaults) + $defaults;

        $clean['social_links'] = array_intersect_key((array) ($clean['social_links'] ?? []), $defaults['social_links']) + $defaults['social_links'];
        $clean['business_hours'] = array_values(array_filter((array) ($clean['business_hours'] ?? []), 'is_array'));
        $clean['destination_ids'] = array_values(array_unique(array_map('intval', (array) ($clean['destination_ids'] ?? []))));
        $clean['tokens'] = ThemeTokens::sanitize((array) ($clean['tokens'] ?? [])) + $defaults['tokens'];
        $clean['packages'] = is_array($clean['packages'] ?? null) ? array_values($clean['packages']) : null;
        $clean['publish'] = (bool) ($clean['publish'] ?? true);
        $clean['is_demo'] = (bool) ($clean['is_demo'] ?? true);

        return $clean;
    }

    /**
     * Blueprint for the live preview. Missing essentials get neutral stand-ins so a preview can be
     * rendered from the very first step; nothing here is ever persisted.
     */
    public static function previewBlueprint(WebsiteDraft $draft): WebsiteBlueprint
    {
        $payload = self::clean($draft->payload ?? []);
        $profile = UpdateAgencyRequest::normalise($payload);

        $themeId = Theme::query()->where('is_active', true)->whereKey($payload['theme_id'])->value('id')
            ?? Theme::query()->where('is_active', true)->orderBy('sort_order')->value('id');

        $destinationIds = Destination::query()->where('is_active', true)->whereIn('id', $payload['destination_ids'])->pluck('id')->all();
        $destinationIds = array_values(array_filter($payload['destination_ids'], fn (int $id) => in_array($id, $destinationIds, true)));

        if ($destinationIds === []) {
            $destinationIds = Destination::query()->where('is_active', true)->orderBy('sort_order')->limit(1)->pluck('id')->all();
        }

        return WebsiteBlueprint::fromArray([
            ...$profile,
            'name' => filled($profile['name'] ?? null) ? $profile['name'] : 'Your Agency Name',
            // Contact details that would fail validation are simply left out of the preview.
            'email' => filter_var($profile['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $profile['email'] : null,
            'slug' => 'preview-'.substr(str_replace('-', '', (string) $draft->id), 0, 12),
            'theme_id' => $themeId,
            'destination_ids' => $destinationIds,
            'tokens' => $payload['tokens'],
            'packages' => self::packages($payload['packages']),
            'logo_media_id' => self::usableMedia($payload['logo_media_id'], $draft),
            'logo_light_media_id' => self::usableMedia($payload['logo_light_media_id'], $draft),
            'favicon_media_id' => self::usableMedia($payload['favicon_media_id'], $draft),
            'publish' => false,
            'created_by' => $draft->user_id,
        ]);
    }

    /** @param array<string, mixed> $validated output of finalRules() */
    public static function finalBlueprint(WebsiteDraft $draft, array $validated): WebsiteBlueprint
    {
        $profile = UpdateAgencyRequest::normalise($validated);

        return WebsiteBlueprint::fromArray([
            ...$profile,
            'slug' => $validated['slug'] ?? null,
            'theme_id' => $validated['theme_id'],
            'destination_ids' => $validated['destination_ids'],
            'tokens' => $validated['tokens'] ?? [],
            'packages' => self::packages($validated['packages'] ?? null),
            'logo_media_id' => self::usableMedia($validated['logo_media_id'] ?? null, $draft),
            'logo_light_media_id' => self::usableMedia($validated['logo_light_media_id'] ?? null, $draft),
            'favicon_media_id' => self::usableMedia($validated['favicon_media_id'] ?? null, $draft),
            'publish' => (bool) ($validated['publish'] ?? false),
            'is_demo' => (bool) ($validated['is_demo'] ?? true),
            'idempotency_key' => (string) $draft->id,   // a double-submitted wizard can only ever create one website
            'created_by' => $draft->user_id,
        ]);
    }

    /** @return list<array{id: int, featured: bool, price: ?float, collections: list<string>}>|null */
    private static function packages(?array $packages): ?array
    {
        if ($packages === null) {
            return null;
        }

        return array_map(fn (array $row) => [
            'id' => (int) $row['id'],
            'featured' => (bool) ($row['featured'] ?? false),
            'price' => isset($row['price']) && $row['price'] !== '' ? (float) $row['price'] : null,
            'collections' => array_values(array_intersect((array) ($row['collections'] ?? []), array_keys(SectionRegistry::PACKAGE_COLLECTIONS))),
        ], array_values(array_filter($packages, fn ($row) => is_array($row) && isset($row['id']))));
    }

    /** Only shared assets or the user's own pending wizard uploads may be attached to a new website. */
    private static function usableMedia(mixed $mediaId, WebsiteDraft $draft): ?int
    {
        if (blank($mediaId)) {
            return null;
        }

        return MediaAsset::query()->whereKey((int) $mediaId)->whereNull('agency_id')
            ->where(fn ($q) => $q->where('folder', '!=', 'wizard-uploads')->orWhere('uploaded_by', $draft->user_id))
            ->value('id');
    }
}
