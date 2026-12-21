<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum PageType: string
{
    use HasOptions;

    case Home = 'home';
    case Packages = 'packages';
    case About = 'about';
    case Contact = 'contact';
    case Legal = 'legal';
    case ThankYou = 'thank_you';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Home => 'Homepage',
            self::Packages => 'All packages',
            self::About => 'About us',
            self::Contact => 'Contact us',
            self::Legal => 'Legal',
            self::ThankYou => 'Thank you',
            self::Custom => 'Custom page',
        };
    }
}
