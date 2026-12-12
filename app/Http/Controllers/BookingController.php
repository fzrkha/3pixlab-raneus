<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    //
    public function index(Request $request){
        $search = $request->search;

        $bookings = Booking::with('reqBooking')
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
}
