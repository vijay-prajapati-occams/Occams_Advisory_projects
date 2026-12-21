<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum MenuLocation: string
{
    use HasOptions;

    case Header = 'header';
    case Footer = 'footer';
    case Legal = 'legal';

    public function label(): string
    {
        return match ($this) {
            self::Header => 'Header',
            self::Footer => 'Footer',
            self::Legal => 'Legal links',
        };
    }
}
