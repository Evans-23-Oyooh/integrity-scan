<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TwoFactorAuthPin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $userName,
        public string $pin,
        public string $ipAddress,
        public string $userAgent
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your 2FA Login Code - IntegrityScan',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.two-factor-pin',
        );
    }
}
