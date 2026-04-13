<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $bookings = Booking::with(['user', 'resource'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        $this->bookingService->updateStatus($booking, 'approved');
        return back()->with('success', 'Booking approved.');
    }

    public function reject(Booking $booking)
    {
        $this->bookingService->updateStatus($booking, 'rejected');
        return back()->with('success', 'Booking rejected.');
    }
}
