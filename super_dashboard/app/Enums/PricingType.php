<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum PricingType: string
{
    use HasOptions;

    case PerPerson = 'per_person';
    case PerCouple = 'per_couple';
    case PerGroup = 'per_group';
    case OnRequest = 'on_request';

    public function label(): string
    {
        return match ($this) {
            self::PerPerson => 'Per person',
            self::PerCouple => 'Per couple',
            self::PerGroup => 'Per group',
            self::OnRequest => 'On request',
        };
    }
}
