<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Permintaan Pembatalan Pelanggan</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6fb; padding: 24px; color: #1e293b;">
    @php
        $isRequest = $cancelType === 'request_verifikasi';
        $judul = $isRequest
            ? 'PEMBATALAN REQUEST VERIFIKASI (DARI PELANGGAN)'
            : 'PEMBATALAN BOOKING BERJALAN (DARI PELANGGAN)';
        $ketentuanRefund = $isRequest
            ? 'Refund 100% DP ke Pelanggan (Rp' . number_format((int) $reqBooking->dp_nominal, 0, ',', '.') . ')'
            : 'Dana DP Tidak Dikembalikan / Hangus (Rp0 Refund)';
        $targetUrl = $isRequest
            ? route('admin.dashboard', ['search_name' => $reqBooking->nama])
            : route('admin.booking.index', ['search' => $reqBooking->invoice]);
    @endphp

    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
        <div style="background-color: #DC2626; color: #ffffff; padding: 24px; text-align: center;">
            <h2 style="margin: 0;">3PIXLAB STUDIO — NOTIFIKASI ADMIN</h2>
            <p style="margin: 6px 0 0; font-size: 13px; font-weight: bold;">{{ $judul }}</p>
        </div>

        <div style="padding: 24px; font-size: 14px;">
            <p>Halo Admin,</p>
            <p>Pelanggan telah mengajukan pembatalan melalui halaman <strong>Check Invoice</strong>. Mohon segera lakukan pengecekan dan proses pembatalan secara manual di panel admin.</p>

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">No. Invoice</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->invoice }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Nama Pelanggan</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->nama }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">No. WhatsApp / Email</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->no_telp }} / {{ $reqBooking->email }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Paket</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">{{ $reqBooking->package->package ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Jadwal Sesi</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">
                        {{ \Carbon\Carbon::parse($reqBooking->tanggal)->translatedFormat('d F Y') }} ({{ \Carbon\Carbon::parse($reqBooking->waktu)->format('H:i') }} WIB)
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Nominal DP (30%)</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold;">Rp{{ number_format((int) $reqBooking->dp_nominal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #64748b;">Ketentuan Kebijakan</td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; text-align: right; font-weight: bold; color: #DC2626;">{{ $ketentuanRefund }}</td>
                </tr>
            </table>

            <div style="background-color: #FEF2F2; border-left: 4px solid #DC2626; padding: 12px 14px; border-radius: 6px; margin-top: 14px;">
                <strong>Alasan Pembatalan dari Pelanggan:</strong><br>
                {{ $alasan }}
            </div>

            <div style="text-align: center; margin: 24px 0 8px;">
                <a href="{{ $targetUrl }}"
                   style="display: inline-block; background-color: #25336B; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 24px; font-weight: bold; font-size: 14px;">
                    Buka Panel Admin untuk Proses Pembatalan
                </a>
            </div>
        </div>
    </div>
</body>
</html>