<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('app:expire-bookings')]
#[Description('Automatically cancel pending bookings that are older than 15 minutes.')]
class ExpireBookings extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(BookingService $bookingService)
    {
        $this->info('Starting to expire stale bookings...');
        
        $expiredCount = $bookingService->expireStaleBookings();

        if ($expiredCount > 0) {
            $message = "Successfully expired {$expiredCount} stale pending bookings.";
            $this->info($message);
            Log::info($message);
        } else {
            $this->info('No stale bookings found to expire.');
        }
    }
}
