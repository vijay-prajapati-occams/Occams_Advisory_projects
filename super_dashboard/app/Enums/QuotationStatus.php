<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum QuotationStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Sent = 'sent';
    case Accepted = 'accepted';
    case Revised = 'revised';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sent => 'Sent',
            self::Accepted => 'Accepted',
            self::Revised => 'Revised',
            self::Expired => 'Expired',
        };
    }
}
