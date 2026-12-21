<?php

namespace App\Actions\Quotations;

use App\Models\Quotation;

/** Thrown when an action is not allowed in the quotation's current status (e.g. editing a sent quotation). */
class QuotationLocked extends \DomainException
{
    public function __construct(public readonly Quotation $quotation, ?string $message = null)
    {
        parent::__construct($message ?? "Quotation {$quotation->reference()} is {$quotation->status->label()} and can no longer be edited. Create a revision instead.");
    }
}
