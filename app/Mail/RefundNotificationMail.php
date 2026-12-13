<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RefundNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function envelope(): Envelope
    {
        $invoice = $this->booking->reqBooking->invoice ?? '-';

        return new Envelope(
            subject: "Informasi Penolakan & Pengembalian Dana (Refund 100% DP) - {$invoice} | 3PIXLAB",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.refund_notification',
        );
    }
}