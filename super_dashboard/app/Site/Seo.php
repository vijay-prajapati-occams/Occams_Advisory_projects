<?php

namespace App\Site;

/** Everything the <head> needs for one public page. */
final class Seo
{
    /** @param list<array<string, mixed>> $jsonLd */
    public function __construct(
        public string $title,
        public ?string $description = null,
        public ?string $canonical = null,
        public string $robots = 'index,follow',
        public ?string $image = null,
        public string $type = 'website',
        public array $jsonLd = [],
    ) {}

    public function isIndexable(): bool
    {
        return ! str_contains($this->robots, 'noindex');
    }
}
