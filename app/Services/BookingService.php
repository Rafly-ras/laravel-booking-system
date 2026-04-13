<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingService
{
    /**
     * Check if a resource is available for the given time range.
     */
    public function isAvailable($resourceId, $startTime, $endTime): bool
    {
        $start = Carbon::parse($startTime);
        $end = Carbon::parse($endTime);

        return !Booking::where('resource_id', $resourceId)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($query) use ($start, $end) {
                $query->where('start_time', '<', $end)
                      ->where('end_time', '>', $start);
            })->exists();
    }

    /**
     * Create a booking with conflict detection.
     */
    public function createBooking(array $data)
    {
        if (!$this->isAvailable($data['resource_id'], $data['start_time'], $data['end_time'])) {
            throw new \Exception('Resource is already booked for the selected time slot.');
        }

        return Booking::create([
            'user_id' => Auth::id(),
            'resource_id' => $data['resource_id'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => 'pending',
        ]);
    }

    /**
     * Cancel pending bookings older than 15 minutes.
     */
    public function expireStaleBookings(): int
    {
        return Booking::where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(15))
            ->update(['status' => 'cancelled']);
    }
}
