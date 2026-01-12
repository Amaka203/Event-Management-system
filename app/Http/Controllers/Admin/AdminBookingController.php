<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventBooking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = EventBooking::with(['user', 'event', 'transaction']);

        if ($status) {
            $query->where('status', $status);
        }

        $bookings = $query->latest()->paginate(20);
        $counts = EventBooking::selectRaw('status, count(*) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status')
            ->toArray();

        return view('admin.bookings.index', compact('bookings', 'counts'));
    }

    public function show(EventBooking $booking)
    {
        $booking->load(['user', 'event', 'transaction']);
        return view('admin.bookings.show', compact('booking'));
    }
}
