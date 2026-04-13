<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Resource;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $resources = Resource::all();
        $myBookings = Booking::with('resource')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return view('bookings.index', compact('resources', 'myBookings'));
    }

    public function create(Resource $resource)
    {
        return view('bookings.create', compact('resource'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        try {
            $this->bookingService->createBooking($request->all());
            return redirect()->route('bookings.index')->with('success', 'Booking requested successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function calendar()
    {
        return view('bookings.calendar');
    }

    public function getEvents()
    {
        $bookings = Booking::with('resource')
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        $events = $bookings->map(function ($booking) {
            return [
                'id' => $booking->id,
                'title' => $booking->resource->name . ' (' . ucfirst($booking->status) . ')',
                'start' => $booking->start_time->toIso8601String(),
                'end' => $booking->end_time->toIso8601String(),
                'backgroundColor' => $booking->status === 'approved' ? '#10B981' : '#F59E0B', // green-500 : amber-500
                'borderColor' => $booking->status === 'approved' ? '#059669' : '#D97706',
                'allDay' => false,
            ];
        });

        return response()->json($events);
    }
}
