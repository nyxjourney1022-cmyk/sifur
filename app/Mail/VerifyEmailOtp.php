<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerifyEmailOtp extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User   $user,
        public readonly string $otp,
        public readonly string $storeName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Kode Verifikasi Email – {$this->storeName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-email-otp',
        );
    }
}
