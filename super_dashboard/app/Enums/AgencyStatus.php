<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum AgencyStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Preview = 'preview';
    case Published = 'published';
    case Suspended = 'suspended';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Preview => 'Preview',
            self::Published => 'Published',
            self::Suspended => 'Suspended',
            self::Archived => 'Archived',
        };
    }
}
