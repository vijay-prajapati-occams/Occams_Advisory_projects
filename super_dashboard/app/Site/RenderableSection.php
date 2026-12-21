<?php

namespace App\Site;

use App\Models\MediaAsset;
use Illuminate\Support\Collection;

/**
 * A page section with everything it needs already resolved (media, packages, destinations),
 * so theme templates stay free of queries and business rules.
 */
final class RenderableSection
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, MediaAsset>  $media
     * @param  Collection<int, ResolvedPackage>  $packages
     * @param  Collection<int, \App\Models\Destination>  $destinations
     */
    public function __construct(
        public readonly string $type,
        public readonly ?string $variant,
        public readonly array $data,
        public readonly string $domId,
        public readonly int $index,
        public readonly bool $hideOnMobile,
        public readonly bool $hideOnDesktop,
        private readonly array $media,
        public readonly Collection $packages,
        public readonly Collection $destinations,
    ) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function text(string $key, string $default = ''): string
    {
        $value = trim((string) ($this->data[$key] ?? ''));

        return $value !== '' ? $value : $default;
    }

    public function has(string $key): bool
    {
        return filled($this->data[$key] ?? null);
    }

    public function bool(string $key): bool
    {
        return (bool) ($this->data[$key] ?? false);
    }

    public function int(string $key, int $default = 0): int
    {
        return isset($this->data[$key]) ? (int) $this->data[$key] : $default;
    }

    public function media(string $key = 'image'): ?MediaAsset
    {
        $id = $this->data[$key] ?? null;

        return $id ? ($this->media[(int) $id] ?? null) : null;
    }

    /** @return list<SectionRow> */
    public function rows(string $key): array
    {
        return array_map(
            fn (array $row) => new SectionRow($row, $this->media),
            array_values(array_filter((array) ($this->data[$key] ?? []), 'is_array')),
        );
    }

    /** CSS hooks for per-device visibility. */
    public function visibilityClass(): string
    {
        return trim(($this->hideOnMobile ? 'is-hidden-mobile ' : '').($this->hideOnDesktop ? 'is-hidden-desktop' : ''));
    }
}
