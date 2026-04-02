<?php

namespace App\Mail;

use App\Models\SupportMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SupportMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SupportMessage $message)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Support Message: ' . $this->message->subject,
            from: $this->message->email,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.support-message',
        );
    }
}
