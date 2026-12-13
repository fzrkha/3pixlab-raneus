<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Booking;
use App\Models\ReqBooking;
use App\Models\LaporanTransaksi;
use Illuminate\Support\Facades\Mail;
use App\Mail\RefundNotificationMail;

class BookingController extends Controller
{
    /**
     * Daftar Booking Aktif / Diterima (/admin/booking)
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $bookings = Booking::with('reqBooking.package')
            ->where('status', 'accepted')
            ->where('status1', 'ongoing')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('reqBooking', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('invoice', 'like', "%{$search}%")
                      ->orWhere('no_telp', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('admin.booking', compact('bookings'));
    }

    /**
     * Daftar Request Booking Menunggu Konfirmasi (/admin/request)
     */
    public function requests(Request $request)
    {
        $search = $request->search;

        $requests = ReqBooking::with('package')
            ->where('status', 'request')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('invoice', 'like', "%{$search}%")
                      ->orWhere('no_telp', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu', 'asc')
            ->paginate(10);

        return view('admin.request', compact('requests'));
    }

    /**
     * Daftar Pesanan Diterima (/admin/pesanan-diterima)
     */
    public function accepted(Request $request)
    {
        $search = $request->search;
        $statusFilter = $request->status_filter;

        $acceptedBookings = Booking::with(['reqBooking.package', 'pengguna'])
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
            ->paginate(10);

        return view('admin.pesanan_diterima', compact('acceptedBookings'));
    }

    /**
     * Terima Request Booking (Accept -> Ubah Status & Masuk ke Booking Aktif)
     */
    public function acceptRequest(Request $request, string $id)
    {
        $request->validate([
            'response' => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($request, $id) {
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

            Booking::create([
                'id_booking' => $idBooking,
                'id_reqbook' => $reqBooking->id_reqbook,
                'username' => Auth::user()->username,
                'response' => $request->response ?: 'Request booking telah diterima oleh admin.',
                'status' => 'accepted',
                'status1' => 'ongoing',
            ]);

            return back()->with(
                'success',
                "Request dari {$reqBooking->nama} ({$reqBooking->invoice}) berhasil diterima dan masuk ke daftar Booking aktif."
            );
        });
    }
    
    /**
     * Tolak Request Booking (Decline -> Simpan Alasan Penolakan & Refund 100% DP)
     */
    public function declineRequest(Request $request, string $id)
    {
        $request->validate([
            'response' => 'required|string|max:1000',
        ], [
            'response.required' => 'Alasan penolakan wajib diisi sebelum mengirim.',
        ]);

        return DB::transaction(function () use ($request, $id) {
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

            Booking::create([
                'id_booking' => $idBooking,
                'id_reqbook' => $reqBooking->id_reqbook,
                'username' => Auth::user()->username,
                'response' => $request->response,
                'status' => 'declined',
                'status1' => 'cleared',
            ]);

            return back()->with('success', "Request dari {$reqBooking->nama} telah ditolak. Segera proses refund 100% DP sebesar Rp" . number_format($reqBooking->dp_nominal, 0, ',', '.') . '.');
        });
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
     * Batalkan Booking Aktif (Batal Klien = Refund 50% DP | Batal Studio = Refund 100% DP)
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

        return DB::transaction(function () use ($request, $id) {
            $booking = Booking::with('reqBooking')
                ->where('id_booking', $id)
                ->where('status', 'accepted')
                ->where('status1', 'ongoing')
                ->lockForUpdate()
                ->firstOrFail();

            $dpNominal = (int) $booking->reqBooking->dp_nominal;

            if ($request->pihak_pembatal === 'klien') {
                $refundNominal = (int) round($dpNominal * 0.5);
                $pemasukanStudio = $dpNominal - $refundNominal;
                $ringkasanRefund = 'Batal Klien (Refund 50% DP: Rp' . number_format($refundNominal, 0, ',', '.')
                    . ' | Pemasukan Studio: Rp' . number_format($pemasukanStudio, 0, ',', '.') . ')';
            } else {
                $refundNominal = $dpNominal;
                $pemasukanStudio = 0;
                $ringkasanRefund = 'Batal Studio (Refund 100% DP: Rp' . number_format($refundNominal, 0, ',', '.') . ')';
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

            return back()->with(
                'success',
                "Booking {$booking->reqBooking->nama} ({$booking->reqBooking->invoice}) dibatalkan. {$ringkasanRefund}."
            );
        });
    }

    /**
     * Selesaikan Booking Aktif -> Masuk Laporan Berhasil
     */
    public function finishBooking(Request $request, string $id)
    {
        $request->validate([
            'soft_file' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $booking = Booking::with('reqBooking.package')
                ->where('id_booking', $id)
                ->where('status', 'accepted')
                ->where('status1', 'ongoing')
                ->lockForUpdate()
                ->firstOrFail();

            $totalPemasukan = (int) ($booking->reqBooking->package->price ?? $booking->reqBooking->dp_nominal);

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
                'pemasukan' => $totalPemasukan,
                'soft_file' => $request->soft_file,
                'tanggal' => now()->toDateString(),
                'status' => 'success',
                'notes' => $request->notes ?: 'Sesi foto selesai dan pelunasan diterima.',
            ]);

            return back()->with('success', "Booking {$booking->reqBooking->nama} telah diselesaikan dan masuk ke Laporan Berhasil.");
        });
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

    /**
     * Kirim Email Notifikasi Refund (Dipanggil Bersamaan Saat Klik Tombol WA)
     */
    public function sendRefundNotification(string $id)
    {
        $booking = Booking::with(['reqBooking.package', 'pengguna'])
            ->where('id_booking', $id)
            ->where('status', 'declined')
            ->firstOrFail();

        $req = $booking->reqBooking;

        if (!$req || empty($req->email)) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat email klien tidak ditemukan.',
            ], 422);
        }

        try {
            Mail::to($req->email)->send(new RefundNotificationMail($booking));

            $stamp = '[Notifikasi Refund WA & Email dikirim pada ' . now()->format('d/m/Y H:i') . ']';
            if (!str_contains((string) $booking->response, '[Notifikasi Refund WA & Email dikirim')) {
                $booking->update([
                    'response' => trim(($booking->response ?? '') . "\n" . $stamp),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Email refund berhasil dikirim ke {$req->email} dan tab WhatsApp telah dibuka.",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tab WhatsApp terbuka, namun email gagal dikirim dari server: ' . $e->getMessage(),
            ], 500);
        }
    }
}