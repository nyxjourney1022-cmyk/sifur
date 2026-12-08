<?php

namespace App\Mail;

use App\Models\ReservasiCustom;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservasiCustomAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly ReservasiCustom $reservasi,
        public readonly string          $storeName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "[SIFUR] Pesanan Custom Baru #{$this->reservasi->id}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.reservasi-custom-admin');
    }
}
