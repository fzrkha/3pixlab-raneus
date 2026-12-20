<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $isUpdate ? 'Pembaruan Tautan / Catatan Booking' : 'Sesi Foto Selesai' }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #F4F6FA; padding: 24px; color: #1E293B;">
    @php
        $req = $booking->reqBooking;
        $hargaPaket = (int) ($req->package->price ?? 0);
        $dpNominal = (int) ($req->dp_nominal ?? 0);
        $totalLunas = $hargaPaket > 0 ? $hargaPaket : $dpNominal;

        $rawNotes = $laporan?->notes ?? '';
        $adminNoteOnly = $rawNotes;
        if (str_starts_with($rawNotes, 'Pembayaran 100% Lunas') && str_contains($rawNotes, ' — ')) {
            $adminNoteOnly = explode(' — ', $rawNotes, 2)[1];
        }
    @endphp

    <div style="max-width: 600px; margin: 0 auto; background-color: #FFFFFF; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.08);">
        <div style="background-color: #25336B; color: #FFFFFF; padding: 24px 28px;">
            <h2 style="margin: 0; font-size: 20px;">3PIXLAB</h2>
            <p style="margin: 6px 0 0; font-size: 13px; color: #CBD5E1;">
                {{ $isUpdate ? 'Pemberitahuan Perubahan Tautan / Catatan Transaksi' : 'Konfirmasi Penyelesaian Sesi Foto & Pelunasan' }}
            </p>
        </div>

        <div style="padding: 28px;">
            <p style="margin-top: 0; font-size: 14px;">
                Halo <strong>{{ $req->nama ?? 'Pelanggan' }}</strong>,
            </p>

            @if ($isUpdate)
                <p style="font-size: 14px; line-height: 1.6;">
                    Admin <strong>3PIXLAB</strong> telah memperbarui <strong>tautan hasil foto</strong> atau <strong>catatan transaksi</strong> untuk pesanan Anda berikut ini:
                </p>
            @else
                <p style="font-size: 14px; line-height: 1.6;">
                    Terima kasih telah mempercayakan sesi foto Anda bersama <strong>3PIXLAB</strong>. Pesanan Anda telah <strong>SELESAI</strong> dan status pembayaran tercatat <strong>100% Lunas</strong>.
                </p>
            @endif

            <table style="width: 100%; border-collapse: collapse; margin: 18px 0; font-size: 13px;">
                <tr>
                    <td style="padding: 8px 0; color: #64748B; width: 38%;">No. Invoice</td>
                    <td style="padding: 8px 0; font-weight: bold;">{{ $req->invoice ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748B;">Paket</td>
                    <td style="padding: 8px 0; font-weight: bold;">{{ $req->package->package ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748B;">Jadwal Sesi</td>
                    <td style="padding: 8px 0; font-weight: bold;">
                        {{ $req ? \Carbon\Carbon::parse($req->tanggal)->format('d-m-Y') : '-' }}
                        ({{ $req ? \Carbon\Carbon::parse($req->waktu)->format('H:i') : '-' }} WIB)
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748B;">Lokasi</td>
                    <td style="padding: 8px 0; font-weight: bold;">{{ $req->alamat ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748B;">Status Pembayaran</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #16A34A;">
                        100% Lunas (Rp{{ number_format($totalLunas, 0, ',', '.') }})
                    </td>
                </tr>
            </table>

            <div style="background-color: #F8FAFC; border-left: 4px solid #E63F89; border-radius: 8px; padding: 14px 16px; margin-bottom: 18px; font-size: 13px;">
                <div style="margin-bottom: 10px;">
                    <strong>Tautan / Soft File Hasil Foto:</strong><br>
                    @if (!empty($laporan?->soft_file))
                        @if (filter_var($laporan->soft_file, FILTER_VALIDATE_URL))
                            <a href="{{ $laporan->soft_file }}" style="color: #E63F89; font-weight: bold; word-break: break-all;">
                                {{ $laporan->soft_file }}
                            </a>
                        @else
                            <span>{{ $laporan->soft_file }}</span>
                        @endif
                    @else
                        <span style="color: #64748B;">Belum dilampirkan</span>
                    @endif
                </div>

                <div>
                    <strong>Catatan Admin:</strong><br>
                    @if (!empty($adminNoteOnly))
                        <span style="white-space: pre-line;">{{ $adminNoteOnly }}</span>
                    @else
                        <span style="color: #64748B;">-</span>
                    @endif
                </div>
            </div>

            <p style="font-size: 12px; color: #64748B; margin-bottom: 0;">
                Anda juga dapat mengecek detail status dan tautan ini kapan saja melalui menu <strong>Check</strong> pada website kami menggunakan kode invoice <strong>{{ $req->invoice ?? '-' }}</strong>.
            </p>
        </div>
    </div>
</body>
</html>