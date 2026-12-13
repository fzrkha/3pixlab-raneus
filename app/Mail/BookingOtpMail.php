<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $nama;
    public string $noTelp;

    public function __construct(string $otp, string $nama, string $noTelp)
    {
        $this->otp = $otp;
        $this->nama = $nama;
        $this->noTelp = $noTelp;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Kode Verifikasi Booking ({$this->otp}) - 3PIXLAB Studio",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_otp',
        );
    }
}