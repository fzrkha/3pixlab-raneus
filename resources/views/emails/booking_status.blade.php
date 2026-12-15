<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Booking 3PIXLAB</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6fb; padding: 24px; color: #1e293b;">
    @php
        $req = $booking->reqBooking;
        $headerColor = match ($statusType) {
            'accepted' => '#16A34A',
            'declined' => '#DC2626',
            'cancelled' => '#1E293B',
            default => '#25336B',
        };
        $headerTitle = match ($statusType) {
            'accepted' => 'BOOKING DITERIMA',
            'declined' => 'PENGAJUAN BOOKING DITOLAK',
            'cancelled' => 'JADWAL BOOKING DIBATALKAN',
            default => 'UPDATE STATUS BOOKING',
        };
    @endphp

    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
        <div style="background-color: {{ $headerColor }}; color: #ffffff; padding: 24px; text-align: center;">
            <h2 style="margin: 0;">3PIXLAB STUDIO</h2>
            <p style="margin: 6px 0 0; font-size: 13px; font-weight: bold;">{{ $headerTitle }}</p>
        </div>

        <div style="padding: 24px; font-size: 14px;">
            <p>Halo <strong>{{ $req->nama }}</strong>,</p>

            @if ($statusType === 'accepted')
                <p>Pengajuan booking sesi foto Anda telah <strong>DITERIMA</strong> oleh admin. Berikut detail jadwal yang telah dikonfirmasi:</p>
            @elseif ($statusType === 'declined')
                <p>Mohon maaf, pengajuan booking Anda belum dapat kami terima. Berikut rincian penolakan dan pengembalian dana DP Anda:</p>
            @elseif ($statusType === 'cancelled')
                <p>Kami informasikan bahwa jadwal booking sesi foto Anda telah <strong>DIBATALKAN</strong>. Berikut rincian pembatalan dan ketentuan refund DP:</p>
            @endif

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">No. Invoice</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $req->invoice }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Paket</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $req->package->package ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Jadwal Sesi</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">
                        {{ \Carbon\Carbon::parse($req->tanggal)->translatedFormat('d F Y') }} ({{ \Carbon\Carbon::parse($req->waktu)->format('H:i') }} WIB)
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Lokasi</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $req->alamat }}</td>
                </tr>

                @if ($statusType === 'accepted')
                    @php
                        $hargaPaket = (int) ($req->package->price ?? 0);
                        $dpNominal = (int) $req->dp_nominal;
                        $sisa = max(0, $hargaPaket - $dpNominal);
                    @endphp
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">DP Terbayar</td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold; color: #16A34A;">Rp{{ number_format($dpNominal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Sisa Pelunasan</td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">Rp{{ number_format($sisa, 0, ',', '.') }}</td>
                    </tr>
                @elseif ($statusType === 'declined')
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Wajib Refund (100% DP)</td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold; color: #DC2626;">Rp{{ number_format((int) $req->dp_nominal, 0, ',', '.') }}</td>
                    </tr>
                @elseif ($statusType === 'cancelled')
                    <tr>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Nominal Refund DP</td>
                        <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold; color: #DC2626;">
                            Rp{{ number_format((int) ($extra['refund_nominal'] ?? 0), 0, ',', '.') }}
                            ({{ ($extra['pihak_pembatal'] ?? 'klien') === 'klien' ? '50% DP - Batal Klien' : '100% DP - Batal Studio' }})
                        </td>
                    </tr>
                @endif
            </table>

            <div style="background-color: #f8fafc; border-left: 4px solid {{ $headerColor }}; padding: 12px 14px; border-radius: 6px; margin-top: 14px;">
                <strong>{{ $statusType === 'accepted' ? 'Catatan Admin:' : 'Alasan / Keterangan:' }}</strong><br>
                {{ $extra['alasan'] ?? $booking->response ?? '-' }}
            </div>

            @if (in_array($statusType, ['declined', 'cancelled']))
                <p style="margin-top: 16px; font-size: 13px; color: #475569;">
                    Tim admin kami akan segera memproses pengembalian dana (refund) sesuai nominal di atas. Terima kasih.
                </p>
            @endif
        </div>
    </div>
</body>
</html>