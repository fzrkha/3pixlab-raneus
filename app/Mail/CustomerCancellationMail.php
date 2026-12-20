<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ReqBooking;

class CustomerCancellationMail extends Mailable
{
    use Queueable, SerializesModels;

    public ReqBooking $reqBooking;
    public string $cancelType; // 'request_verifikasi' | 'booking_berjalan'
    public string $alasan;

    public function __construct(ReqBooking $reqBooking, string $cancelType, string $alasan)
    {
        $this->reqBooking = $reqBooking->loadMissing('package');
        $this->cancelType = $cancelType;
        $this->alasan = $alasan;
    }

    public function envelope(): Envelope
    {
        $label = $this->cancelType === 'request_verifikasi'
            ? 'Permintaan Pembatalan Request Verifikasi'
            : 'Permintaan Pembatalan Booking Berjalan';

        return new Envelope(
            subject: "[{$label}] {$this->reqBooking->invoice} - {$this->reqBooking->nama}"
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer_cancellation'
        );
    }
}