<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ReqBooking;

class BookingInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public ReqBooking $reqBooking;

    public function __construct(ReqBooking $reqBooking)
    {
        $this->reqBooking = $reqBooking->loadMissing('package');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice & Detail Booking 3PIXLAB - {$this->reqBooking->invoice}"
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_invoice'
        );
    }
}