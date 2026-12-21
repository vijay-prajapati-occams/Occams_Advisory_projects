<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum InquiryType: string
{
    use HasOptions;

    case Inquiry = 'inquiry';
    case QuotationRequest = 'quotation_request';

    public function label(): string
    {
        return match ($this) {
            self::Inquiry => 'Inquiry',
            self::QuotationRequest => 'Quotation request',
        };
    }
}
