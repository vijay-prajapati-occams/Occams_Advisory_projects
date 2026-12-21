<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum LeadStatus: string
{
    use HasOptions;

    case New = 'new';
    case Contacted = 'contacted';
    case QuotationSent = 'quotation_sent';
    case FollowUp = 'follow_up';
    case Converted = 'converted';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Contacted => 'Contacted',
            self::QuotationSent => 'Quotation sent',
            self::FollowUp => 'Follow-up',
            self::Converted => 'Converted',
            self::Closed => 'Closed',
        };
    }
}
