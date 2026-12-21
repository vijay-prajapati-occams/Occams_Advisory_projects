<?php

namespace App\Site;

final class NavLink
{
    /** @param list<NavLink> $children */
    public function __construct(
        public readonly string $label,
        public readonly string $url,
        public readonly bool $newTab = false,
        public readonly bool $active = false,
        public readonly array $children = [],
    ) {}
}
