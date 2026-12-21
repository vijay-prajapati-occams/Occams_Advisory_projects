<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DiscountType: string
{
    use HasOptions;

    case None = 'none';
    case Percent = 'percent';
    case Fixed = 'fixed';

    public function label(): string
    {
        return match ($this) {
            self::None => 'No discount',
            self::Percent => 'Percentage',
            self::Fixed => 'Fixed amount',
        };
    }
}
