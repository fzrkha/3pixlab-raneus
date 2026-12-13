<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReqBooking;
use App\Models\Booking;
use App\Models\Event;

class AdminController extends Controller
{
    public function index()
    {
        $pendingCount = ReqBooking::where('status', 'request')->count();
        $activeBookingCount = Booking::where('status', 'accepted')
            ->where('status1', 'ongoing')
            ->count();

        $recentRequests = ReqBooking::with('package')
            ->where('status', 'request')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $upcomingEvents = Event::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->limit(5)
            ->get();

        $activeBookings = Booking::with('reqBooking')
            ->where('status', 'accepted')
            ->limit(5)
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