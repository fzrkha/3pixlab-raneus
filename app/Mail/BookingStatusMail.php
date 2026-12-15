<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Booking;

class BookingStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;
    public string $statusType; // 'accepted' | 'declined' | 'cancelled'
    public array $extra;

    public function __construct(Booking $booking, string $statusType, array $extra = [])
    {
        $this->booking = $booking->loadMissing(['reqBooking.package', 'pengguna']);
        $this->statusType = $statusType;
        $this->extra = $extra;
    }

    public function envelope(): Envelope
    {
        $invoice = $this->booking->reqBooking->invoice ?? '-';

        $subject = match ($this->statusType) {
            'accepted' => "Booking Diterima - 3PIXLAB ({$invoice})",
            'declined' => "Pengajuan Booking Ditolak & Info Refund DP - 3PIXLAB ({$invoice})",
            'cancelled' => "Pembatalan Jadwal Booking & Info Refund - 3PIXLAB ({$invoice})",
            default => "Update Status Booking - 3PIXLAB ({$invoice})",
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_status'
        );
    }
}