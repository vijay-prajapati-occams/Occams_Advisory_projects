<?php

namespace App\Actions\Quotations;

use App\Mail\QuotationMail;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/** Queues the quotation e-mail (PDF attached) to the customer and marks the quotation as sent. */
class SendQuotationEmail
{
    public function __construct(private readonly MarkQuotationSent $markSent) {}

    /**
     * @throws ValidationException when the quotation has no customer e-mail address
     * @throws QuotationLocked when the quotation was superseded or has expired
     */
    public function handle(Quotation $quotation, ?User $by = null, ?string $message = null): Quotation
    {
        if (blank($quotation->customer_email) || ! filter_var($quotation->customer_email, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'customer_email' => 'Add the customer\'s e-mail address to the quotation before sending it.',
            ]);
        }

        // Validates the status first, so nothing is queued for a quotation that may not be sent.
        $this->markSent->handle($quotation, $by, 'email');

        Mail::to($quotation->customer_email, $quotation->customer_name)
            ->queue(new QuotationMail($quotation, filled($message) ? trim((string) $message) : null));

        return $quotation;
    }
}
