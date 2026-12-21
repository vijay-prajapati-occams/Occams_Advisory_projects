<?php

namespace App\Site;

use App\Models\MediaAsset;

/** One row of a repeater field (a slide, a testimonial, an FAQ…). */
final class SectionRow
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, MediaAsset>  $media
     */
    public function __construct(private readonly array $data, private readonly array $media = []) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function text(string $key): string
    {
        return trim((string) ($this->data[$key] ?? ''));
    }

    public function has(string $key): bool
    {
        return filled($this->data[$key] ?? null);
    }

    public function media(string $key = 'image'): ?MediaAsset
    {
        $id = $this->data[$key] ?? null;

        return $id ? ($this->media[(int) $id] ?? null) : null;
    }
}
