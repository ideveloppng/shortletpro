<?php

use Illuminate\Support\Facades\Schedule;
use App\Models\Booking;
use Carbon\Carbon;

/**
 * Enforce 12:00 PM Policy
 * Runs every hour to transition booking statuses.
 */
Schedule::call(function () {
    $now = Carbon::now();
    $today = Carbon::today();

    // Logic: If current time is 12:00 PM or later
    if ($now->hour >= 12) {
        
        // 1. AUTO-CANCEL: Pending bookings whose checkout date is today or earlier
        Booking::where('status', 'pending')
            ->where('check_out', '<=', $today)
            ->update(['status' => 'cancelled']);

        // 2. AUTO-COMPLETE: Confirmed bookings whose checkout date is today or earlier
        Booking::where('status', 'confirmed')
            ->where('check_out', '<=', $today)
            ->update(['status' => 'completed']);
    }
})->hourly();