<?php

namespace App\Actions\Agency;

use Illuminate\Support\Arr;

/**
 * Everything needed to generate one agency website. Built from the wizard draft,
 * a CSV import row, or the clone form – always from already-validated input.
 */
final readonly class WebsiteBlueprint
{
    /**
     * @param  list<int>  $destinationIds  first entry is the primary destination
     * @param  array<string, string>  $tokens  colour overrides
     * @param  list<array{id: int, featured?: bool, price?: ?float, collections?: list<string>}>|null  $packages  null = auto-assign suggested packages
     * @param  array<string, ?string>  $socialLinks
     * @param  list<array{label: string, value: string}>  $businessHours
     */
    public function __construct(
        public string $name,
        public int $themeId,
        public array $destinationIds,
        public ?string $slug = null,
        public ?string $tagline = null,
        public ?string $shortDescription = null,
        public ?string $about = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $whatsapp = null,
        public ?string $address = null,
        public ?string $city = null,
        public ?string $state = null,
        public ?string $country = null,
        public array $socialLinks = [],
        public array $businessHours = [],
        public ?int $logoMediaId = null,
        public ?int $logoLightMediaId = null,
        public ?int $faviconMediaId = null,
        public array $tokens = [],
        public ?array $packages = null,
        public bool $publish = false,
        public bool $isDemo = true,
        public ?string $idempotencyKey = null,
        public ?int $createdBy = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        $nullable = fn (string $key): ?string => filled($data[$key] ?? null) ? trim((string) $data[$key]) : null;

        return new self(
            name: trim((string) $data['name']),
            themeId: (int) $data['theme_id'],
            destinationIds: array_values(array_unique(array_map('intval', Arr::wrap($data['destination_ids'] ?? [])))),
            slug: $nullable('slug'),
            tagline: $nullable('tagline'),
            shortDescription: $nullable('short_description'),
            about: $nullable('about'),
            email: $nullable('email'),
            phone: $nullable('phone'),
            whatsapp: $nullable('whatsapp'),
            address: $nullable('address'),
            city: $nullable('city'),
            state: $nullable('state'),
            country: $nullable('country'),
            socialLinks: array_filter((array) ($data['social_links'] ?? []), 'filled'),
            businessHours: array_values(array_filter(
                (array) ($data['business_hours'] ?? []),
                fn ($row) => is_array($row) && filled($row['label'] ?? null) && filled($row['value'] ?? null),
            )),
            logoMediaId: filled($data['logo_media_id'] ?? null) ? (int) $data['logo_media_id'] : null,
            logoLightMediaId: filled($data['logo_light_media_id'] ?? null) ? (int) $data['logo_light_media_id'] : null,
            faviconMediaId: filled($data['favicon_media_id'] ?? null) ? (int) $data['favicon_media_id'] : null,
            tokens: (array) ($data['tokens'] ?? []),
            packages: isset($data['packages']) && is_array($data['packages']) ? array_values($data['packages']) : null,
            publish: (bool) ($data['publish'] ?? false),
            isDemo: (bool) ($data['is_demo'] ?? true),
            idempotencyKey: $nullable('idempotency_key'),
            createdBy: isset($data['created_by']) ? (int) $data['created_by'] : null,
        );
    }
}
