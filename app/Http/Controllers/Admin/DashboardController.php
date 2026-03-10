<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Apartment;
use App\Models\Dispute;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\DisputeResolvedToParty;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard Overview.
     */
    public function index()
    {
        // 1. Calculations
        $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');
        $platformEarnings = $totalRevenue * 0.10;
        
        $totalApartments = Apartment::count();
        $occupiedToday = Booking::where('check_in', '<=', Carbon::today())
            ->where('check_out', '>=', Carbon::today())
            ->where('status', 'confirmed')
            ->distinct('apartment_id')->count();
        
        $occupancyRate = $totalApartments > 0 ? ($occupiedToday / $totalApartments) * 100 : 0;
        $pendingApprovals = Apartment::where('is_approved', false)->count();
        $activeDisputesCount = Dispute::where('status', 'open')->count();

        // 2. Feed & Chart
        $recentActivity = Booking::with(['apartment', 'user'])->latest()->take(5)->get();
        
        $months = []; $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            $revenueData[] = Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->sum('total_price');
        }

        return view('admin.dashboard', compact(
            'totalRevenue', 'platformEarnings', 'occupancyRate', 
            'pendingApprovals', 'activeDisputesCount', 'recentActivity', 
            'months', 'revenueData'
        ));
    }

    public function financials()
    {
        $allPayments = Booking::where('payment_status', 'paid')->with(['apartment.user', 'user'])->latest()->paginate(15);
        return view('admin.financials.index', compact('allPayments'));
    }

    public function disputes()
    {
        $disputes = Dispute::with(['booking.apartment.user', 'user'])->latest()->get();
        return view('admin.disputes.index', compact('disputes'));
    }

    public function resolveDispute($id)
    {
        $dispute = Dispute::with(['user', 'booking.apartment.user'])->findOrFail($id);
        $dispute->update(['status' => 'resolved']);

        // TRIGGER: Notify both Customer and Host
        Mail::to($dispute->user->email)->send(new DisputeResolvedToParty($dispute));
        Mail::to($dispute->booking->apartment->user->email)->send(new DisputeResolvedToParty($dispute));

        return back()->with('success', 'Dispute resolved and parties notified.');
    }
}