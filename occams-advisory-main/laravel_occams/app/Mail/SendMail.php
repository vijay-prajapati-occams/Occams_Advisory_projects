<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = $this->data;
        $emailFrom = $data['email_from'] ?? 'info@occamsadvisory.com';
        $emailSubject = $data['email_subject'] ?? 'Occams Advisory';
        $emailView = $data['email_view'];
        $mail = $this->from($emailFrom)->subject($emailSubject)->view('emails.'.$emailView);

        $attachments = $data['email_attachments'] ?? [];

        if(!empty($attachments)){
            foreach($attachments as $attachment){
                $mail = $mail->attach($attachment);
            }
        }

        return $mail;
    }
}
