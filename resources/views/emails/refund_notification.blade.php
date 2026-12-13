<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Refund 3PIXLAB</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6fb; padding: 24px; color: #1e293b;">
    @php
        $req = $booking->reqBooking;
        // Bersihkan catatan sistem jika sudah pernah tercatat di response
        $alasanBersih = preg_replace('/\s*\[Notifikasi Refund.*?\]$/', '', $booking->response ?? '');
    @endphp

    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06);">
        <div style="background-color: #394D96; color: #ffffff; padding: 22px 28px;">
            <h2 style="margin: 0; font-size: 20px;">3PIXLAB Studio</h2>
            <p style="margin: 4px 0 0; font-size: 13px; opacity: 0.9;">Pemberitahuan Status Pemesanan & Pengembalian Dana (Refund)</p>
        </div>

        <div style="padding: 26px 28px; font-size: 14px; line-height: 1.6;">
            <p>Halo <strong>{{ $req->nama ?? 'Klien' }}</strong>,</p>

            <p>Mohon maaf, permintaan pemesanan sesi foto Anda tidak dapat kami proses dengan rincian berikut:</p>

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 13px;">
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; font-weight: bold; width: 40%;">No. Invoice</td>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $req->invoice ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; font-weight: bold;">Paket</td>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $req->package->package ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; font-weight: bold;">Jadwal Diajukan</td>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                        {{ $req ? \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') : '-' }}
                        ({{ $req ? \Carbon\Carbon::parse($req->waktu)->format('H:i') : '-' }} WIB)
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; font-weight: bold;">Nominal Refund (100% DP)</td>
                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; color: #dc2626; font-weight: bold;">
                        Rp{{ number_format($req->dp_nominal ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </table>

            <div style="background-color: #fef2f2; border-left: 4px solid #dc2626; padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; color: #7f1d1d;">
                <strong>Alasan Penolakan:</strong><br>
                {{ $alasanBersih }}
            </div>

            <p>Sesuai kebijakan 3PIXLAB, kami akan mengembalikan <strong>100% uang DP</strong> Anda. Silakan balas email ini atau konfirmasi melalui pesan WhatsApp yang telah kami kirimkan dengan menyertakan <strong>nomor rekening bank atau e-wallet</strong> tujuan pengembalian dana.</p>

            <p style="margin-top: 24px; margin-bottom: 0;">Terima kasih atas pengertian Anda,<br><strong>Tim 3PIXLAB</strong></p>
        </div>
    </div>
</body>
</html>