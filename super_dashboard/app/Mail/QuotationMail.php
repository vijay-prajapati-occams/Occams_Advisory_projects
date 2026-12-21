<?php

namespace App\Mail;

use App\Models\Agency;
use App\Models\Quotation;
use App\Services\Quotations\QuotationDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * The quotation sent to the customer, with the branded PDF attached.
 * Queued: generating the PDF and talking to the mail server never blocks the dashboard.
 */
class QuotationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** A quotation deleted while the job waited in the queue is simply not sent. */
    public bool $deleteWhenMissingModels = true;

    public int $tries = 3;

    public function __construct(public Quotation $quotation, public ?string $personalMessage = null) {}

    public function envelope(): Envelope
    {
        $agencyName = $this->agencyName();
        $replyTo = $this->replyToAddress();

        return new Envelope(
            from: new Address((string) config('mail.from.address'), $agencyName),
            replyTo: $replyTo ? [new Address($replyTo, $agencyName)] : [],
            subject: "Your quotation {$this->quotation->reference()} from {$agencyName}",
        );
    }

    public function content(): Content
    {
        $document = app(QuotationDocument::class)->data($this->quotation);

        return new Content(
            view: 'mail.quotation',
            text: 'mail.quotation-text',
            with: [
                'quotation' => $this->quotation,
                'reference' => $document['reference'],
                'agency' => $document['agency'],
                'colors' => $document['colors'],
                'total' => $document['money']($document['calc']['total'] ?? $this->quotation->total),
                'personalMessage' => $this->personalMessage,
                'replyTo' => $this->replyToAddress(),
            ],
        );
    }

    /** @return list<Attachment> */
    public function attachments(): array
    {
        $quotation = $this->quotation;
        $document = app(QuotationDocument::class);

        return [
            Attachment::fromData(fn () => $document->pdf($quotation), $document->filename($quotation))
                ->withMime('application/pdf'),
        ];
    }

    private function agencyName(): string
    {
        return (string) (data_get($this->quotation->snapshot, 'agency.name') ?: config('app.name'));
    }

    /** Replies go to the agency – its current address, or the one captured on the quotation. */
    private function replyToAddress(): ?string
    {
        $email = Agency::query()->withTrashed()->whereKey($this->quotation->agency_id)->value('email')
            ?: data_get($this->quotation->snapshot, 'agency.email');

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? (string) $email : null;
    }
}
