<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DomainType: string
{
    use HasOptions;

    case Subdomain = 'subdomain';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Subdomain => 'Managed subdomain',
            self::Custom => 'Custom domain',
        };
    }
}
