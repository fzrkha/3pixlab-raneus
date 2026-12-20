<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\LaporanTransaksi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingCompletedNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;
    public ?LaporanTransaksi $laporan;
    public bool $isUpdate;

    public function __construct(Booking $booking, ?LaporanTransaksi $laporan = null, bool $isUpdate = false)
    {
        $this->booking = $booking;
        $this->laporan = $laporan;
        $this->isUpdate = $isUpdate;
    }

    public function envelope(): Envelope
    {
        $invoice = $this->booking->reqBooking->invoice ?? '-';

        $subject = $this->isUpdate
            ? "Pembaruan Tautan Hasil Foto / Catatan Booking ({$invoice}) - 3PIXLAB"
            : "Sesi Foto Selesai & Tautan Hasil Foto ({$invoice}) - 3PIXLAB";

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-completed',
        );
    }
}