<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DestinationType: string
{
    use HasOptions;

    case Country = 'country';
    case Region = 'region';
    case City = 'city';
    case Area = 'area';

    public function label(): string
    {
        return match ($this) {
            self::Country => 'Country',
            self::Region => 'Region',
            self::City => 'City',
            self::Area => 'Area / island',
        };
    }
}
