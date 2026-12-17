<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BeyondBordersTransactionalMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $subjectLine,
        public string $fromAddressEmail,
        public string $fromNameLabel,
        public ?string $replyToEmail,
        public array $viewDataPayload
    ) {
    }

    public function envelope(): Envelope
    {
        $replyTo = $this->replyToEmail ? [new Address($this->replyToEmail, 'Beyond Borders Support')] : [];

        return new Envelope(
            from: new Address($this->fromAddressEmail, $this->fromNameLabel),
            replyTo: $replyTo,
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.beyondborders.transactional',
            with: array_merge($this->viewDataPayload, [
                'subjectLine' => $this->subjectLine,
            ]),
        );
    }
}
