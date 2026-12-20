<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Booking 3PIXLAB</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6fb; padding: 24px; color: #1e293b;">
    @php
        $hargaPaket = (int) ($reqBooking->package->price ?? 0);
        $dpNominal = (int) $reqBooking->dp_nominal;
        $sisaPelunasan = max(0, $hargaPaket - $dpNominal);
    @endphp

    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
        <div style="background-color: #25336B; color: #ffffff; padding: 24px; text-align: center;">
            <h2 style="margin: 0;">3PIXLAB STUDIO</h2>
            <p style="margin: 6px 0 0; font-size: 13px; color: #cbd5e1;">Invoice & Detail Pesanan (Menunggu Konfirmasi Admin)</p>
        </div>

        <div style="padding: 24px;">
            <p>Halo <strong>{{ $reqBooking->nama }}</strong>,</p>
            <p>Terima kasih telah melakukan pembayaran DP dan mengunggah bukti transfer. Pesanan Anda telah kami terima dan saat ini berstatus <strong>Menunggu Konfirmasi Admin</strong>.</p>

            <table style="width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 14px;">
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">No. Invoice</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->invoice }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Status Pesanan</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold; color: #d97706;">Menunggu Konfirmasi Admin</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Paket</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->package->package ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Total Harga Paket</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">Rp{{ number_format($hargaPaket, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">DP 30% (Terunggah)</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold; color: #16A34A;">Rp{{ number_format($dpNominal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Sisa Pelunasan</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">Rp{{ number_format($sisaPelunasan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Jadwal Sesi</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">
                        {{ \Carbon\Carbon::parse($reqBooking->tanggal)->translatedFormat('d F Y') }} ({{ \Carbon\Carbon::parse($reqBooking->waktu)->format('H:i') }} WIB)
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Lokasi</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->alamat }}</td>
                </tr>
            </table>

            <div style="text-align: center; margin: 24px 0;">
                <a href="{{ route('booking.check', ['invoice' => $reqBooking->invoice]) }}"
                   style="display: inline-block; background-color: #E63F89; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 24px; font-weight: bold; font-size: 14px;">
                    Cek Status Invoice Online
                </a>
            </div>

            <p style="font-size: 12px; color: #64748b; line-height: 1.6;">
                Admin kami akan segera memverifikasi bukti transfer DP Anda dan mengirimkan pemberitahuan konfirmasi jadwal melalui email dan WhatsApp.
            </p>
        </div>
    </div>
</body>
</html>