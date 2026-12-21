<?php

namespace App\Notifications;

use App\Enums\InquiryType;
use App\Models\Agency;
use App\Models\Inquiry;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewInquiryNotification extends Notification
{
    public function __construct(private readonly Inquiry $inquiry, private readonly Agency $agency) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $i = $this->inquiry;
        $isQuote = $i->type === InquiryType::QuotationRequest;

        $mail = (new MailMessage)
            ->subject(($isQuote ? 'Quotation request' : 'New inquiry').' from '.$i->name.' – '.$this->agency->name)
            ->greeting($isQuote ? 'New quotation request' : 'New website inquiry')
            ->line('**'.$i->name.'** sent '.($isQuote ? 'a quotation request' : 'an inquiry').' through the '.$this->agency->name.' website.');

        foreach ([
            'Email' => $i->email, 'Phone' => $i->phone, 'WhatsApp' => $i->whatsapp, 'Package' => $i->package_title,
            'Destination' => $i->destination, 'Travel date' => $i->travel_date?->format('j M Y'),
            'Adults' => $i->adults, 'Children' => $i->children, 'Budget' => $i->budget,
        ] as $label => $value) {
            if (filled($value)) {
                $mail->line("**$label:** $value");
            }
        }

        if (filled($i->message)) {
            $mail->line('**Message:**')->line($i->message);
        }

        if ($i->lead_id) {
            $mail->action('Open lead', admin_url('admin.leads.show', $i->lead_id));
        }

        if (filled($i->email)) {
            $mail->replyTo($i->email, $i->name);
        }

        return $mail;
    }
}
