<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Package;
use App\Models\ReqBooking;
use App\Models\Booking;
use App\Models\Event;
use App\Models\MonthlySchedule;
use App\Models\DailySchedule;
use App\Models\PaymentSetting;
use App\Models\Pengguna;
use App\Mail\BookingInvoiceMail;
use App\Mail\CustomerCancellationMail;
use App\Services\QrisService;


class MainController extends Controller
{
    private array $defaultHours = ['10:00', '13:00', '16:00'];

    public function index()
    {
        return view('index');
    }

    public function package()
    {
        $packages = Package::where('status', 'available')->get();

        return view('package', compact('packages'));
    }

    public function booking(Request $request)
    {
        $regulerPackages = Package::where('status', 'available')->get();

        $selectedPackageId = $request->query('package');
        $bookingType = $request->query('type', 'reguler');

        return view('form', compact('regulerPackages', 'selectedPackageId', 'bookingType'));
    }

    public function checkCustomCode(Request $request)
    {
        $code = trim($request->query('code', ''));

        $package = Package::where('code', $code)
            ->where('status', 'available')
            ->first();

        if (!$package) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode paket custom tidak ditemukan atau sudah tidak berlaku.'
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'package' => [
                'id_package' => $package->id_package,
                'nama' => $package->package,
                'deskripsi' => $package->desc_package,
                'price' => $package->price,
                'dp_nominal' => (int) round($package->price * 0.3),
            ]
        ]);
    }

    public function calendarData(Request $request)
    {
        $monthParam = $request->query('month', now()->format('Y-m'));

        try {
            $startOfMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Exception $e) {
            $startOfMonth = now()->startOfMonth();
        }

        $minMonth = now()->startOfMonth();
        $maxMonth = now()->startOfMonth()->addMonths(11);

        if ($startOfMonth->lt($minMonth)) {
            $startOfMonth = $minMonth->copy();
        } elseif ($startOfMonth->gt($maxMonth)) {
            $startOfMonth = $maxMonth->copy();
        }

        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $bulanStr = $startOfMonth->format('Y-m');

        $monthly = MonthlySchedule::where('bulan', $bulanStr)->first();
        $globalHours = $monthly ? $monthly->jam_tersedia : $this->defaultHours;

        $dailyOverrides = DailySchedule::whereBetween('tanggal', [
            $startOfMonth->toDateString(),
            $endOfMonth->toDateString()
        ])->get()->keyBy('tanggal');

        $acceptedBookings = Booking::with(['reqBooking.package'])
            ->where('status', 'accepted')
            ->whereHas('reqBooking', function ($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('tanggal', [
                    $startOfMonth->toDateString(),
                    $endOfMonth->toDateString()
                ]);
            })
            ->get();

        $bookedHoursByDate = [];
        $schedulesByDate = [];

        foreach ($acceptedBookings as $b) {
            $tgl = $b->reqBooking->tanggal;
            $jam = Carbon::parse($b->reqBooking->waktu)->format('H:i');
            $bookedHoursByDate[$tgl][] = $jam;

            $startDt = Carbon::parse($tgl . ' ' . $b->reqBooking->waktu);
            $endDt = $startDt->copy()->addHours(2);

            $schedulesByDate[$tgl][] = [
                'title' => 'Sesi Foto 3PIXLAB - ' . $b->reqBooking->nama,
                'time_label' => $startDt->format('H:i') . ' - ' . $endDt->format('H:i'),
                'dates' => $startDt->format('Ymd\THis') . '/' . $endDt->format('Ymd\THis'),
                'details' => "Invoice: {$b->reqBooking->invoice} | Paket: " . ($b->reqBooking->package->package ?? '-') . " | Telp: {$b->reqBooking->no_telp}",
                'location' => $b->reqBooking->alamat ?? 'Studio 3PIXLAB',
            ];
        }

        $pendingRequests = ReqBooking::with('package')
            ->where('status', 'request')
            ->whereNotNull('paid_at')
            ->whereBetween('tanggal', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString()
            ])
            ->orderBy('waktu', 'asc')
            ->get();

        $pendingDates = $pendingRequests->pluck('tanggal')->unique()->values()->toArray();

        $pendingByDate = [];
        foreach ($pendingRequests as $req) {
            $pendingByDate[$req->tanggal][] = [
                'id_reqbook' => $req->id_reqbook,
                'invoice' => $req->invoice,
                'nama' => $req->nama,
                'email' => $req->email,
                'no_telp' => $req->no_telp,
                'alamat' => $req->alamat ?? '-',
                'tanggal' => $req->tanggal,
                'tanggal_formatted' => Carbon::parse($req->tanggal)->format('d-m-Y'),
                'waktu' => Carbon::parse($req->waktu)->format('H:i'),
                'dp_nominal' => number_format($req->dp_nominal, 0, ',', '.'),
                'package_name' => $req->package->package ?? '-',
                'bukti_transfer_url' => $req->bukti_transfer ? asset('img/' . $req->bukti_transfer) : null,
            ];
        }

        $events = Event::whereDate('tanggal', '<=', $endOfMonth->toDateString())
            ->where(function ($query) use ($startOfMonth) {
                $query->whereDate('tanggal_selesai', '>=', $startOfMonth->toDateString())
                      ->orWhere(function ($q) use ($startOfMonth) {
                          $q->whereNull('tanggal_selesai')
                            ->whereDate('tanggal', '>=', $startOfMonth->toDateString());
                      });
            })
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();

        $eventDatesMap = [];

        foreach ($events as $ev) {
            $evStart = Carbon::parse($ev->tanggal)->startOfDay();
            $evEnd = $ev->tanggal_selesai ? Carbon::parse($ev->tanggal_selesai)->startOfDay() : $evStart->copy();

            $loopDate = $evStart->lt($startOfMonth) ? $startOfMonth->copy() : $evStart->copy();
            $loopEnd = $evEnd->gt($endOfMonth) ? $endOfMonth->copy() : $evEnd->copy();

            while ($loopDate->lte($loopEnd)) {
                $dStr = $loopDate->toDateString();
                $eventDatesMap[$dStr] = true;

                $startDt = Carbon::parse($dStr . ' ' . $ev->waktu);
                $endDt = Carbon::parse($dStr . ' ' . $ev->waktu_selesai);
                $eventTitle = ($ev->nama_event ?: 'Event ' . ucfirst($ev->jenis_event)) . ' - 3PIXLAB';

                $schedulesByDate[$dStr][] = [
                    'title' => $eventTitle,
                    'time_label' => $startDt->format('H:i') . ' - ' . $endDt->format('H:i'),
                    'dates' => $startDt->format('Ymd\THis') . '/' . $endDt->format('Ymd\THis'),
                    'details' => 'Jenis Event: ' . ucfirst($ev->jenis_event),
                    'location' => 'Studio 3PIXLAB',
                ];

                $loopDate->addDay();
            }
        }

        $companyEventsNotice = $events->where('jenis_event', 'perusahaan')->map(function ($ev) {
            $startFormatted = Carbon::parse($ev->tanggal)->translatedFormat('d F Y');
            $endFormatted = $ev->tanggal_selesai ? Carbon::parse($ev->tanggal_selesai)->translatedFormat('d F Y') : $startFormatted;

            return [
                'tanggal_formatted' => $startFormatted === $endFormatted ? $startFormatted : "{$startFormatted} - {$endFormatted}",
                'nama_event' => $ev->nama_event ?: 'Event Perusahaan',
                'waktu' => Carbon::parse($ev->waktu)->format('H:i'),
                'waktu_selesai' => Carbon::parse($ev->waktu_selesai)->format('H:i'),
            ];
        })->values();

        $days = [];
        $cursor = $startOfMonth->copy();

        while ($cursor->lte($endOfMonth)) {
            $dateStr = $cursor->toDateString();
            $isPast = $cursor->lt(now()->startOfDay());

            $override = $dailyOverrides->get($dateStr);
            $isLibur = $override ? $override->is_libur : false;
            $baseHours = ($override && !$isLibur && !empty($override->jam_tersedia))
                ? $override->jam_tersedia
                : $globalHours;

            $hasEvent = isset($eventDatesMap[$dateStr]);
            $bookedHours = $bookedHoursByDate[$dateStr] ?? [];

            $availableHours = [];
            if (!$isPast && !$isLibur && !$hasEvent) {
                $availableHours = array_values(array_diff($baseHours, $bookedHours));
            }

            if ($isPast) {
                $status = 'past';
            } elseif ($isLibur) {
                $status = 'libur';
            } elseif ($hasEvent || count($availableHours) === 0) {
                $status = 'penuh';
            } else {
                $status = 'available';
            }

            $days[$dateStr] = [
                'date' => $dateStr,
                'day' => $cursor->day,
                'status' => $status,
                'has_pending' => in_array($dateStr, $pendingDates),
                'pending_requests' => $pendingByDate[$dateStr] ?? [],
                'available_hours' => $availableHours,
                'base_hours' => $baseHours,
                'schedules' => $schedulesByDate[$dateStr] ?? [],
            ];

            $cursor->addDay();
        }

        return response()->json([
            'month' => $bulanStr,
            'month_label' => $startOfMonth->translatedFormat('F Y'),
            'can_prev' => $startOfMonth->gt($minMonth),
            'can_next' => $startOfMonth->lt($maxMonth),
            'prev_month' => $startOfMonth->copy()->subMonth()->format('Y-m'),
            'next_month' => $startOfMonth->copy()->addMonth()->format('Y-m'),
            'global_hours' => $globalHours,
            'days' => $days,
            'company_events' => $companyEventsNotice,
        ]);
    }

    /**
     * Step 1: Simpan Data Booking Awal & Arahkan ke Halaman Pembayaran QRIS Dinamis
     */
    public function storeBooking(Request $request)
    {
        $request->validate([
            'jenis_paket' => 'required|in:reguler,custom',
            'id_package' => 'required|exists:packages,id_package',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'no_telp' => 'required|string|max:16',
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu' => 'required|date_format:H:i',
            'alamat' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'tanggal.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'waktu.required' => 'Silakan pilih jam sesi foto yang tersedia.',
        ]);

        $result = DB::transaction(function () use ($request) {
            $tanggal = $request->tanggal;
            $waktu = $request->waktu;

            $daily = DailySchedule::where('tanggal', $tanggal)->first();
            if ($daily && $daily->is_libur) {
                return ['error' => ['tanggal' => 'Maaf, studio libur pada tanggal tersebut.']];
            }

            $hasEvent = Event::whereDate('tanggal', '<=', $tanggal)
                ->where(function ($query) use ($tanggal) {
                    $query->whereDate('tanggal_selesai', '>=', $tanggal)
                          ->orWhere(function ($q) use ($tanggal) {
                              $q->whereNull('tanggal_selesai')
                                ->whereDate('tanggal', '>=', $tanggal);
                          });
                })
                ->exists();

            if ($hasEvent) {
                return ['error' => ['tanggal' => 'Maaf, jadwal pada tanggal tersebut sudah penuh.']];
            }

            $alreadyBooked = Booking::where('status', 'accepted')
                ->whereHas('reqBooking', function ($q) use ($tanggal, $waktu) {
                    $q->where('tanggal', $tanggal)
                      ->where('waktu', $waktu . ':00');
                })
                ->lockForUpdate()
                ->exists();

            if ($alreadyBooked) {
                return ['error' => ['waktu' => 'Maaf, slot jam tersebut baru saja dipesan klien lain. Silakan pilih jam lain.']];
            }

            $package = Package::findOrFail($request->id_package);
            $dpNominal = (int) round($package->price * 0.3);

            do {
                $idReqbook = 'RQ' . strtoupper(Str::random(5));
            } while (ReqBooking::where('id_reqbook', $idReqbook)->exists());

            $invoice = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $reqBooking = ReqBooking::create([
                'id_reqbook' => $idReqbook,
                'invoice' => $invoice,
                'nama' => $request->nama,
                'email' => $request->email,
                'no_telp' => $request->no_telp,
                'alamat' => $request->alamat,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'tanggal' => $tanggal,
                'waktu' => $waktu . ':00',
                'dp_nominal' => $dpNominal,
                'id_package' => $package->id_package,
                'status' => 'request',
                'created_at' => now()->toDateString(),
            ]);

            return ['reqBooking' => $reqBooking];
        });

        if (isset($result['error'])) {
            return back()->withErrors($result['error'])->withInput();
        }

        return redirect()->route('booking.payment', ['invoice' => $result['reqBooking']->invoice]);
    }

    /**
     * Step 2: Halaman Pembayaran QRIS Dinamis & Unggah Bukti Transfer
     */
    public function payment(string $invoice)
    {
        $reqBooking = ReqBooking::with('package')->where('invoice', $invoice)->firstOrFail();

        if ($reqBooking->paid_at) {
            return redirect()->route('booking.invoice', ['invoice' => $reqBooking->invoice]);
        }

        $paymentSetting = PaymentSetting::first();
        $dynamicQris = null;
        $qrisError = null;

        if ($paymentSetting && !empty($paymentSetting->qris_payload)) {
            try {
                $dynamicQris = QrisService::convertStaticToDynamic(
                    $paymentSetting->qris_payload,
                    (int) $reqBooking->dp_nominal
                );
            } catch (\Throwable $e) {
                $qrisError = $e->getMessage();
            }
        } else {
            $qrisError = 'QRIS pembayaran belum dikonfigurasi oleh admin studio.';
        }

        return view('payment', compact('reqBooking', 'paymentSetting', 'dynamicQris', 'qrisError'));
    }

    /**
     * Step 3: Terima Unggahan Bukti Transfer -> Kirim Email Invoice & Tampilkan Invoice
     */
    public function confirmPayment(Request $request, string $invoice)
    {
        $reqBooking = ReqBooking::with('package')->where('invoice', $invoice)->firstOrFail();

        if ($reqBooking->paid_at) {
            return redirect()->route('booking.invoice', ['invoice' => $reqBooking->invoice]);
        }

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'bukti_transfer.required' => 'Anda wajib mengunggah tangkapan layar bukti transfer terlebih dahulu.',
            'bukti_transfer.image' => 'File bukti transfer harus berupa gambar (JPG, PNG, atau WEBP).',
            'bukti_transfer.max' => 'Ukuran gambar bukti transfer maksimal 5 MB.',
        ]);

        $directory = public_path('img/bukti_transfer');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $ext = $request->file('bukti_transfer')->getClientOriginalExtension() ?: 'jpg';
        $filename = $reqBooking->invoice . '-' . Str::uuid() . '.' . $ext;
        $request->file('bukti_transfer')->move($directory, $filename);

        $reqBooking->update([
            'bukti_transfer' => 'bukti_transfer/' . $filename,
            'paid_at' => now(),
        ]);

        try {
            Mail::to($reqBooking->email)->send(new BookingInvoiceMail($reqBooking));
        } catch (\Throwable $e) {
            Log::error("Gagal kirim email invoice {$reqBooking->invoice}: " . $e->getMessage());
        }

        return redirect()
            ->route('booking.invoice', ['invoice' => $reqBooking->invoice])
            ->with('payment_submitted', "Bukti transfer berhasil diunggah! Invoice dan detail pesanan juga telah dikirim ke email {$reqBooking->email}.");
    }

    /**
     * Step 4: Tampilkan Invoice & Detail Pesanan di Layar Pelanggan
     */
    public function invoice(string $invoice)
    {
        $reqBooking = ReqBooking::with(['package', 'booking'])->where('invoice', $invoice)->firstOrFail();

        if (!$reqBooking->paid_at) {
            return redirect()->route('booking.payment', ['invoice' => $reqBooking->invoice]);
        }

        return view('invoice', compact('reqBooking'));
    }

    /**
     * Halaman Check Invoice untuk Pelanggan
     */
    public function checkInvoice(Request $request)
    {
        $invoiceQuery = strtoupper(trim((string) $request->query('invoice', '')));
        $reqBooking = null;
        $bookingStatusKey = null;
        $notFound = false;

        if ($invoiceQuery !== '') {
            $reqBooking = ReqBooking::with(['package', 'booking.laporanTransaksi'])
                ->where('invoice', $invoiceQuery)
                ->first();

            if (!$reqBooking) {
                $notFound = true;
            } else {
                $bookingStatusKey = $this->resolveCustomerBookingStatus($reqBooking);
            }
        }

        $adminWaNumber = '6285249917534';

        return view('check', compact(
            'invoiceQuery',
            'reqBooking',
            'bookingStatusKey',
            'notFound',
            'adminWaNumber'
        ));
    }

    /**
     * Proses Pengajuan Pembatalan oleh Pelanggan (Kirim Email Otomatis ke Admin)
     */
    public function requestCancelBooking(Request $request)
    {
        $request->validate([
            'invoice' => 'required|string|exists:req_bookings,invoice',
            'alasan_pembatalan' => 'required|string|max:1000',
        ], [
            'invoice.required' => 'Kode invoice tidak valid.',
            'invoice.exists' => 'Kode invoice tidak ditemukan.',
            'alasan_pembatalan.required' => 'Alasan pembatalan wajib diisi sebelum mengonfirmasi pembatalan.',
        ]);

        $reqBooking = ReqBooking::with(['package', 'booking.laporanTransaksi'])
            ->where('invoice', strtoupper(trim($request->invoice)))
            ->firstOrFail();

        $statusKey = $this->resolveCustomerBookingStatus($reqBooking);

        if (!in_array($statusKey, ['menunggu_verifikasi', 'diterima_berjalan'], true)) {
            return redirect()
                ->route('booking.check', ['invoice' => $reqBooking->invoice])
                ->withErrors(['alasan_pembatalan' => 'Status booking saat ini sudah tidak dapat dibatalkan.']);
        }

        $cancelType = $statusKey === 'menunggu_verifikasi' ? 'request_verifikasi' : 'booking_berjalan';

        $adminEmails = Pengguna::whereIn('level', ['superadmin', 'admin'])
            ->whereNotNull('email')
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($adminEmails) && config('mail.from.address')) {
            $adminEmails = [config('mail.from.address')];
        }

        if (!empty($adminEmails)) {
            try {
                Mail::to($adminEmails)->send(
                    new CustomerCancellationMail($reqBooking, $cancelType, $request->alasan_pembatalan)
                );
            } catch (\Throwable $e) {
                Log::error("Gagal kirim email pembatalan pelanggan {$reqBooking->invoice}: " . $e->getMessage());
            }
        }

        return redirect()
            ->route('booking.check', ['invoice' => $reqBooking->invoice])
            ->with(
                'cancel_submitted',
                'Permintaan pembatalan Anda telah dikirim otomatis ke email dan WhatsApp admin. Tim admin akan segera mengecek dan memproses pembatalan pesanan Anda.'
            );
    }

    /**
     * Menentukan 5 Kategori Status Booking untuk Pelanggan
     */
    private function resolveCustomerBookingStatus(ReqBooking $reqBooking): string
    {
        if (!$reqBooking->paid_at) {
            return 'belum_bayar';
        }

        $booking = $reqBooking->booking;

        if (!$booking) {
            return 'menunggu_verifikasi';
        }

        if ($booking->status === 'declined') {
            return 'ditolak';
        }

        if ($booking->status === 'accepted' && $booking->status1 === 'ongoing') {
            return 'diterima_berjalan';
        }

        if ($booking->status === 'accepted' && $booking->status1 === 'cleared') {
            $laporan = $booking->laporanTransaksi;
            if ($laporan && $laporan->status === 'failed') {
                return 'dibatalkan';
            }

            return 'selesai';
        }

        return 'menunggu_verifikasi';
    }
}