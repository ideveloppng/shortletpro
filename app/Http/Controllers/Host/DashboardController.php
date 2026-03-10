<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hostId = Auth::id();

        // 1. Total Earnings (Sum of all PAID bookings for this host's apartments)
        $totalEarnings = Booking::whereHas('apartment', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        })->where('payment_status', 'paid')->sum('total_price');

        // 2. Active Listings (Count of this host's apartments marked as available)
        $activeListingsCount = Apartment::where('user_id', $hostId)
            ->where('status', 'available')
            ->count();

        // 3. Check-outs Today
        $checkoutsToday = Booking::whereHas('apartment', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        })->whereDate('check_out', Carbon::today())
          ->where('status', '!=', 'cancelled')
          ->count();

        // 4. Monthly Revenue Data for Chart (Last 6 Months)
        $months = [];
        $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M');
            
            $sum = Booking::whereHas('apartment', function ($q) use ($hostId) {
                $q->where('user_id', $hostId);
            })
            ->where('payment_status', 'paid')
            ->whereMonth('created_at', $month->month)
            ->whereYear('created_at', $month->year)
            ->sum('total_price');
            
            $revenueData[] = $sum;
        }

        // 5. Top Properties (Ranked by number of successful bookings)
        $topProperties = Apartment::where('user_id', $hostId)
            ->withCount(['bookings' => function($q) {
                $q->where('payment_status', 'paid');
            }])
            ->orderBy('bookings_count', 'desc')
            ->take(4)
            ->get();

        return view('host.dashboard', compact(
            'totalEarnings', 
            'activeListingsCount', 
            'checkoutsToday', 
            'months', 
            'revenueData', 
            'topProperties'
        ));
    }
}