<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Package;
use App\Models\ReqBooking;
use App\Models\Booking;
use App\Models\Event;
use App\Models\MonthlySchedule;
use App\Models\DailySchedule;

class MainController extends Controller
{
    // Default jam studio jika admin belum mengatur Lapis 1 pada bulan tersebut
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

    /**
     * Validasi Kode Paket Custom via AJAX
     */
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
                'dp_nominal' => (int) round($package->price * 0.5), // DP 50% dari harga paket
            ]
        ]);
    }

    /**
     * Endpoint JSON Kalender untuk Pelanggan & Admin (Rentang 1 Tahun ke Depan)
     */
    public function calendarData(Request $request)
    {
        $monthParam = $request->query('month', now()->format('Y-m')); // Format YYYY-MM

        try {
            $startOfMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Exception $e) {
            $startOfMonth = now()->startOfMonth();
        }

        // Batasi rentang maksimal 12 bulan dari bulan berjalan
        $minMonth = now()->startOfMonth();
        $maxMonth = now()->startOfMonth()->addMonths(11);

        if ($startOfMonth->lt($minMonth)) {
            $startOfMonth = $minMonth->copy();
        } elseif ($startOfMonth->gt($maxMonth)) {
            $startOfMonth = $maxMonth->copy();
        }

        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $bulanStr = $startOfMonth->format('Y-m');

        // 1. Ambil Lapis 1 (Global Monthly Schedule)
        $monthly = MonthlySchedule::where('bulan', $bulanStr)->first();
        $globalHours = $monthly ? $monthly->jam_tersedia : $this->defaultHours;

        // 2. Ambil Lapis 2 (Daily Overrides & Libur)
        $dailyOverrides = DailySchedule::whereBetween('tanggal', [
            $startOfMonth->toDateString(),
            $endOfMonth->toDateString()
        ])->get()->keyBy('tanggal');

        // 3. Ambil Booking yang sudah diterima (status = 'accepted')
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

        // 4. Ambil Request yang masih menunggu (untuk indikator Pink & kartu aksi di Dashboard Admin)
        $pendingRequests = ReqBooking::with('package')
            ->where('status', 'request')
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
            ];
        }

        // 5. Ambil Events (individu & perusahaan)
        $events = Event::whereBetween('tanggal', [
            $startOfMonth->toDateString(),
            $endOfMonth->toDateString()
        ])->orderBy('tanggal')->orderBy('waktu')->get();

        foreach ($events as $ev) {
            $startDt = Carbon::parse($ev->tanggal . ' ' . $ev->waktu);
            $endDt = Carbon::parse($ev->tanggal . ' ' . $ev->waktu_selesai);
            $eventTitle = ($ev->nama_event ?: 'Event ' . ucfirst($ev->jenis_event)) . ' - 3PIXLAB';

            $schedulesByDate[$ev->tanggal][] = [
                'title' => $eventTitle,
                'time_label' => $startDt->format('H:i') . ' - ' . $endDt->format('H:i'),
                'dates' => $startDt->format('Ymd\THis') . '/' . $endDt->format('Ymd\THis'),
                'details' => 'Jenis Event: ' . ucfirst($ev->jenis_event),
                'location' => 'Studio 3PIXLAB',
            ];
        }

        $eventsByDate = $events->groupBy('tanggal');

        // Susun informasi Event Perusahaan saja untuk ditampilkan di bawah kalender pelanggan
        $companyEventsNotice = $events->where('jenis_event', 'perusahaan')->map(function ($ev) {
            return [
                'tanggal_formatted' => Carbon::parse($ev->tanggal)->translatedFormat('l, d F Y'),
                'nama_event' => $ev->nama_event ?: 'Event Perusahaan',
                'waktu' => Carbon::parse($ev->waktu)->format('H:i'),
                'waktu_selesai' => Carbon::parse($ev->waktu_selesai)->format('H:i'),
            ];
        })->values();

        // Bangun data per tanggal dalam bulan tersebut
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

            $hasEvent = $eventsByDate->has($dateStr);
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
     * Simpan Pengajuan Booking Pelanggan ke req_bookings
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
        ], [
            'tanggal.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'waktu.required' => 'Silakan pilih jam sesi foto yang tersedia.',
        ]);

        // Validasi ulang di server untuk mencegah bentrok jadwal (concurrency check)
        return DB::transaction(function () use ($request) {
            $tanggal = $request->tanggal;
            $waktu = $request->waktu;

            // Cek apakah tanggal libur
            $daily = DailySchedule::where('tanggal', $tanggal)->first();
            if ($daily && $daily->is_libur) {
                return back()->withErrors(['tanggal' => 'Maaf, studio libur pada tanggal tersebut.'])->withInput();
            }

            // Cek apakah ada Event pada tanggal tersebut
            $hasEvent = Event::where('tanggal', $tanggal)->exists();
            if ($hasEvent) {
                return back()->withErrors(['tanggal' => 'Maaf, jadwal pada tanggal tersebut sudah penuh.'])->withInput();
            }

            // Cek apakah tanggal + jam sudah dibooking dan diterima
            $alreadyBooked = Booking::where('status', 'accepted')
                ->whereHas('reqBooking', function ($q) use ($tanggal, $waktu) {
                    $q->where('tanggal', $tanggal)
                      ->where('waktu', $waktu . ':00');
                })
                ->lockForUpdate()
                ->exists();

            if ($alreadyBooked) {
                return back()->withErrors(['waktu' => 'Maaf, slot jam tersebut baru saja dipesan klien lain. Silakan pilih jam lain.'])->withInput();
            }

            $package = Package::findOrFail($request->id_package);
            $dpNominal = (int) round($package->price * 0.5);

            // Generate ID unik 7 karakter untuk id_reqbook & nomor invoice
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
                'tanggal' => $tanggal,
                'waktu' => $waktu . ':00',
                'dp_nominal' => $dpNominal,
                'id_package' => $package->id_package,
                'status' => 'request',
                'created_at' => now()->toDateString(),
            ]);

            return redirect()->route('booking.payment', ['invoice' => $reqBooking->invoice]);
        });
    }

    /**
     * Halaman Konfirmasi Pembayaran DP QRIS (Langkah 3)
     */
    public function payment(string $invoice)
    {
        $reqBooking = ReqBooking::with('package')->where('invoice', $invoice)->firstOrFail();

        return view('payment', compact('reqBooking'));
    }
}