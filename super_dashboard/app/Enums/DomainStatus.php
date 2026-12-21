<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DomainStatus: string
{
    use HasOptions;

    case Pending = 'pending';
    case Active = 'active';
    case Failed = 'failed';
    case Disabled = 'disabled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending verification',
            self::Active => 'Active',
            self::Failed => 'Verification failed',
            self::Disabled => 'Disabled',
        };
    }
}
