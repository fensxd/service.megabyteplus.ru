<?php

namespace App\Mail;

use App\Models\B2bLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class B2bLeadCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public B2bLead $lead
    )
    {
    }

    public function envelope(): Envelope
    {
        $subject = 'Новая заявка на подключение';

        if ($this->lead->company) {
            $subject .= " от {$this->lead->company}";
        }

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.b2b-lead-created',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
