<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Booking;
use App\Models\ReqBooking;
use App\Models\LaporanTransaksi;
use App\Mail\BookingStatusMail;
use App\Mail\BookingCompletedNotificationMail;

class BookingController extends Controller
{
    /**
     * Daftar Booking & Pesanan Diterima (/admin/booking)
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $statusFilter = $request->status_filter;

        $bookings = Booking::with(['reqBooking.package', 'pengguna', 'laporanTransaksi'])
            ->where('status', 'accepted')
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status1', $statusFilter);
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('reqBooking', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('invoice', 'like', "%{$search}%")
                      ->orWhere('no_telp', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE WHEN status1 = 'ongoing' THEN 0 ELSE 1 END")
            ->paginate(10);

        return view('admin.booking', compact('bookings'));
    }

    /**
     * Terima Request Booking (Accept -> Otomatis Kirim Email ke Pelanggan)
     */
    public function acceptRequest(Request $request, string $id)
    {
        $request->validate([
            'response' => 'nullable|string|max:1000',
        ]);

        $booking = DB::transaction(function () use ($request, $id) {
            $reqBooking = ReqBooking::where('id_reqbook', $id)
                ->where('status', 'request')
                ->lockForUpdate()
                ->firstOrFail();

            do {
                $idBooking = 'BK' . strtoupper(Str::random(8));
            } while (Booking::where('id_booking', $idBooking)->exists());

            $reqBooking->update([
                'status' => 'response',
            ]);

            return Booking::create([
                'id_booking' => $idBooking,
                'id_reqbook' => $reqBooking->id_reqbook,
                'username' => Auth::user()->username,
                'response' => $request->response ?: 'Request booking telah diterima oleh admin.',
                'status' => 'accepted',
                'status1' => 'ongoing',
            ]);
        });

        $booking->load(['reqBooking.package', 'pengguna']);
        $req = $booking->reqBooking;

        try {
            Mail::to($req->email)->send(new BookingStatusMail($booking, 'accepted'));
        } catch (\Throwable $e) {
            Log::error("Gagal kirim email accept {$req->invoice}: " . $e->getMessage());
        }

        return back()->with(
            'success',
            "Request dari {$req->nama} ({$req->invoice}) berhasil diterima. Pemberitahuan otomatis telah dikirim ke email {$req->email}."
        );
    }

    /**
     * Tolak / Batalkan Request Booking (Decline -> Otomatis Kirim Email Refund 100% DP)
     */
    public function declineRequest(Request $request, string $id)
    {
        $request->validate([
            'response' => 'required|string|max:1000',
        ], [
            'response.required' => 'Alasan penolakan/pembatalan wajib diisi sebelum mengirim.',
        ]);

        $booking = DB::transaction(function () use ($request, $id) {
            $reqBooking = ReqBooking::where('id_reqbook', $id)
                ->where('status', 'request')
                ->lockForUpdate()
                ->firstOrFail();

            do {
                $idBooking = 'BK' . strtoupper(Str::random(8));
            } while (Booking::where('id_booking', $idBooking)->exists());

            $reqBooking->update([
                'status' => 'response',
            ]);

            return Booking::create([
                'id_booking' => $idBooking,
                'id_reqbook' => $reqBooking->id_reqbook,
                'username' => Auth::user()->username,
                'response' => $request->response,
                'status' => 'declined',
                'status1' => 'cleared',
            ]);
        });

        $booking->load(['reqBooking.package', 'pengguna']);
        $req = $booking->reqBooking;

        try {
            Mail::to($req->email)->send(new BookingStatusMail($booking, 'declined'));
        } catch (\Throwable $e) {
            Log::error("Gagal kirim email decline {$req->invoice}: " . $e->getMessage());
        }

        return back()->with(
            'success',
            "Request dari {$req->nama} telah ditolak/dibatalkan (wajib refund 100% DP Rp" . number_format($req->dp_nominal, 0, ',', '.') . "). Pemberitahuan otomatis telah dikirim ke email {$req->email}."
        );
    }

    /**
     * Hapus Data Request Booking
     */
    public function destroyRequest(string $id)
    {
        $reqBooking = ReqBooking::where('id_reqbook', $id)
            ->where('status', 'request')
            ->firstOrFail();

        $reqBooking->delete();

        return back()->with('success', 'Data request booking berhasil dihapus.');
    }

    /**
     * Daftar Pesanan Ditolak (/admin/pesanan-ditolak)
     */
    public function declined(Request $request)
    {
        $search = $request->search;

        $declinedBookings = Booking::with(['reqBooking.package', 'pengguna'])
            ->where('status', 'declined')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('reqBooking', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('invoice', 'like', "%{$search}%")
                      ->orWhere('no_telp', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('admin.req_denied', compact('declinedBookings'));
    }

    /**
     * Batalkan Booking Berjalan -> Klien Batal (DP Hangus 0%) | Admin/Studio Batal (Refund 100% DP)
     */
    public function cancelBooking(Request $request, string $id)
    {
        $request->validate([
            'pihak_pembatal' => 'required|in:klien,studio',
            'notes' => 'required|string|max:1000',
        ], [
            'pihak_pembatal.required' => 'Pilih pihak yang membatalkan pesanan.',
            'notes.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $data = DB::transaction(function () use ($request, $id) {
            $booking = Booking::with('reqBooking.package')
                ->where('id_booking', $id)
                ->where('status', 'accepted')
                ->where('status1', 'ongoing')
                ->lockForUpdate()
                ->firstOrFail();

            $dpNominal = (int) $booking->reqBooking->dp_nominal;

            if ($request->pihak_pembatal === 'klien') {
                $refundNominal = 0;
                $pemasukanStudio = $dpNominal;
                $ringkasanRefund = 'Batal Klien (DP Tidak Dikembalikan / Hangus | Pemasukan Studio: Rp'
                    . number_format($pemasukanStudio, 0, ',', '.') . ')';
            } else {
                $refundNominal = $dpNominal;
                $pemasukanStudio = 0;
                $ringkasanRefund = 'Batal Studio (Refund 100% DP: Rp'
                    . number_format($refundNominal, 0, ',', '.') . ')';
            }

            $booking->update([
                'status1' => 'cleared',
            ]);

            do {
                $idTrans = 'TR' . now()->format('ymd') . strtoupper(Str::random(7));
            } while (LaporanTransaksi::where('id_trans', $idTrans)->exists());

            LaporanTransaksi::create([
                'id_trans' => $idTrans,
                'id_booking' => $booking->id_booking,
                'username' => Auth::user()->username,
                'pemasukan' => $pemasukanStudio,
                'soft_file' => null,
                'tanggal' => now()->toDateString(),
                'status' => 'failed',
                'notes' => "{$ringkasanRefund} — Alasan: {$request->notes}",
            ]);

            return [
                'booking' => $booking,
                'refundNominal' => $refundNominal,
                'ringkasanRefund' => $ringkasanRefund,
            ];
        });

        /** @var Booking $booking */
        $booking = $data['booking'];
        $refundNominal = $data['refundNominal'];
        $ringkasanRefund = $data['ringkasanRefund'];
        $req = $booking->reqBooking;

        try {
            Mail::to($req->email)->send(new BookingStatusMail($booking, 'cancelled', [
                'pihak_pembatal' => $request->pihak_pembatal,
                'refund_nominal' => $refundNominal,
                'alasan' => $request->notes,
            ]));
        } catch (\Throwable $e) {
            Log::error("Gagal kirim email cancel {$req->invoice}: " . $e->getMessage());
        }

        return back()->with(
            'success',
            "Booking {$req->nama} ({$req->invoice}) dibatalkan. {$ringkasanRefund}. Pemberitahuan otomatis telah dikirim ke email {$req->email}."
        );
    }

    /**
     * Selesaikan Booking Aktif -> Pembayaran 100% Lunas, Masuk Laporan Berhasil & Kirim Email Otomatis
     */
    public function finishBooking(Request $request, string $id)
    {
        $request->validate([
            'soft_file' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $data = DB::transaction(function () use ($request, $id) {
            $booking = Booking::with('reqBooking.package')
                ->where('id_booking', $id)
                ->where('status', 'accepted')
                ->where('status1', 'ongoing')
                ->lockForUpdate()
                ->firstOrFail();

            $hargaPaket = (int) ($booking->reqBooking->package->price ?? $booking->reqBooking->dp_nominal);
            $dpNominal = (int) $booking->reqBooking->dp_nominal;
            $sisaPelunasan = max(0, $hargaPaket - $dpNominal);

            $booking->update([
                'status1' => 'cleared',
            ]);

            do {
                $idTrans = 'TR' . now()->format('ymd') . strtoupper(Str::random(7));
            } while (LaporanTransaksi::where('id_trans', $idTrans)->exists());

            $rincianLunas = 'Pembayaran 100% Lunas (Total: Rp' . number_format($hargaPaket, 0, ',', '.')
                . ' | DP 30%: Rp' . number_format($dpNominal, 0, ',', '.')
                . ' | Pelunasan Akhir: Rp' . number_format($sisaPelunasan, 0, ',', '.') . ')';

            $catatanFinal = $request->filled('notes')
                ? "{$rincianLunas} — {$request->notes}"
                : "{$rincianLunas} — Sesi foto selesai dan pelunasan diterima.";

            $laporan = LaporanTransaksi::create([
                'id_trans' => $idTrans,
                'id_booking' => $booking->id_booking,
                'username' => Auth::user()->username,
                'pemasukan' => $hargaPaket,
                'soft_file' => $request->soft_file,
                'tanggal' => now()->toDateString(),
                'status' => 'success',
                'notes' => $catatanFinal,
            ]);

            return [
                'booking' => $booking,
                'laporan' => $laporan,
                'hargaPaket' => $hargaPaket,
            ];
        });

        /** @var Booking $booking */
        $booking = $data['booking'];
        /** @var LaporanTransaksi $laporan */
        $laporan = $data['laporan'];
        $hargaPaket = $data['hargaPaket'];
        $req = $booking->reqBooking;

        try {
            Mail::to($req->email)->send(new BookingCompletedNotificationMail($booking, $laporan, false));
        } catch (\Throwable $e) {
            Log::error("Gagal kirim email finish {$req->invoice}: " . $e->getMessage());
        }

        return back()->with(
            'success',
            "Booking {$req->nama} ({$req->invoice}) telah diselesaikan dengan status 100% Lunas (Rp" . number_format($hargaPaket, 0, ',', '.') . "). Pemberitahuan otomatis telah dikirim ke email {$req->email}."
        );
    }

    /**
     * Ubah Tautan & Catatan Transaksi pada Booking Selesai -> Kirim Email Otomatis Perubahan
     */
    public function updateCompletion(Request $request, string $id)
    {
        $request->validate([
            'soft_file' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $data = DB::transaction(function () use ($request, $id) {
            $booking = Booking::with(['reqBooking.package', 'laporanTransaksi'])
                ->where('id_booking', $id)
                ->where('status', 'accepted')
                ->where('status1', 'cleared')
                ->lockForUpdate()
                ->firstOrFail();

            $hargaPaket = (int) ($booking->reqBooking->package->price ?? $booking->reqBooking->dp_nominal);
            $dpNominal = (int) $booking->reqBooking->dp_nominal;
            $sisaPelunasan = max(0, $hargaPaket - $dpNominal);

            $rincianLunas = 'Pembayaran 100% Lunas (Total: Rp' . number_format($hargaPaket, 0, ',', '.')
                . ' | DP 30%: Rp' . number_format($dpNominal, 0, ',', '.')
                . ' | Pelunasan Akhir: Rp' . number_format($sisaPelunasan, 0, ',', '.') . ')';

            $catatanFinal = $request->filled('notes')
                ? "{$rincianLunas} — {$request->notes}"
                : "{$rincianLunas} — Sesi foto selesai dan pelunasan diterima.";

            $laporan = $booking->laporanTransaksi;
            if ($laporan) {
                $laporan->update([
                    'soft_file' => $request->soft_file,
                    'notes' => $catatanFinal,
                ]);
            } else {
                do {
                    $idTrans = 'TR' . now()->format('ymd') . strtoupper(Str::random(7));
                } while (LaporanTransaksi::where('id_trans', $idTrans)->exists());

                $laporan = LaporanTransaksi::create([
                    'id_trans' => $idTrans,
                    'id_booking' => $booking->id_booking,
                    'username' => Auth::user()->username,
                    'pemasukan' => $hargaPaket,
                    'soft_file' => $request->soft_file,
                    'tanggal' => now()->toDateString(),
                    'status' => 'success',
                    'notes' => $catatanFinal,
                ]);
            }

            return [
                'booking' => $booking,
                'laporan' => $laporan,
            ];
        });

        /** @var Booking $booking */
        $booking = $data['booking'];
        /** @var LaporanTransaksi $laporan */
        $laporan = $data['laporan'];
        $req = $booking->reqBooking;

        try {
            Mail::to($req->email)->send(new BookingCompletedNotificationMail($booking, $laporan, true));
        } catch (\Throwable $e) {
            Log::error("Gagal kirim email update completion {$req->invoice}: " . $e->getMessage());
        }

        return back()->with(
            'success',
            "Tautan hasil foto dan catatan transaksi untuk {$req->nama} ({$req->invoice}) berhasil diperbarui. Pemberitahuan otomatis telah dikirim ke email {$req->email}."
        );
    }

    /**
     * Hapus Riwayat Pesanan Ditolak
     */
    public function destroyDeclined(string $id)
    {
        DB::transaction(function () use ($id) {
            $booking = Booking::where('id_booking', $id)
                ->where('status', 'declined')
                ->firstOrFail();

            $idReqbook = $booking->id_reqbook;
            $booking->delete();

            ReqBooking::where('id_reqbook', $idReqbook)->delete();
        });

        return back()->with('success', 'Riwayat pesanan ditolak berhasil dihapus.');
    }
}