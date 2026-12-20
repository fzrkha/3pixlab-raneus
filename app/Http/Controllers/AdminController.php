<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReqBooking;
use App\Models\Booking;
use App\Models\Event;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();

        $pendingCount = ReqBooking::where('status', 'request')
            ->whereNotNull('paid_at')
            ->count();

        $activeBookingCount = Booking::where('status', 'accepted')
            ->where('status1', 'ongoing')
            ->count();

        $searchName = trim((string) $request->query('search_name', ''));
        $filterDate = $request->query('filter_date');

        $recentRequests = ReqBooking::with('package')
            ->where('status', 'request')
            ->whereNotNull('paid_at')
            ->when($searchName !== '', function ($query) use ($searchName) {
                $query->where('nama', 'like', "%{$searchName}%");
            })
            ->when($filterDate, function ($query) use ($filterDate) {
                $query->whereDate('tanggal', $filterDate);
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu', 'asc')
            ->get();

        // 3 Event terdekat (mempertimbangkan tanggal mulai hingga tanggal selesai)
        $upcomingEvents = Event::where(function ($query) use ($today) {
                $query->whereDate('tanggal_selesai', '>=', $today)
                      ->orWhere(function ($q) use ($today) {
                          $q->whereNull('tanggal_selesai')
                            ->whereDate('tanggal', '>=', $today);
                      });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu', 'asc')
            ->limit(3)
            ->get();

        // 3 Booking aktif dengan tanggal terdekat
        $activeBookings = Booking::with('reqBooking')
            ->join('req_bookings', 'bookings.id_reqbook', '=', 'req_bookings.id_reqbook')
            ->where('bookings.status', 'accepted')
            ->where('bookings.status1', 'ongoing')
            ->whereDate('req_bookings.tanggal', '>=', $today)
            ->orderBy('req_bookings.tanggal', 'asc')
            ->orderBy('req_bookings.waktu', 'asc')
            ->select('bookings.*')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'pendingCount',
            'activeBookingCount',
            'recentRequests',
            'upcomingEvents',
            'activeBookings'
        ));
    }
}