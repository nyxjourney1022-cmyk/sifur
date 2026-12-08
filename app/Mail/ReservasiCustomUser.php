<?php

namespace App\Mail;

use App\Models\ReservasiCustom;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservasiCustomUser extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly ReservasiCustom $reservasi,
        public readonly string          $storeName,
        public readonly string          $storeWhatsapp,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Reservasi Custom Diterima – {$this->storeName}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.reservasi-custom-user');
    }
}
