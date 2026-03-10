<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Booking;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function features() { return view('pages.features'); }
    public function pricing() { return view('pages.pricing'); }
    public function support() { return view('pages.support'); }

    public function properties()
    {
        $apartments = Apartment::where('status', 'available')
            ->where('is_approved', true)
            ->latest()
            ->get();

        return view('pages.properties', compact('apartments'));
    }

    public function show($id)
    {
        $apartment = Apartment::findOrFail($id);

        if (!$apartment->is_approved && (!auth()->check() || auth()->user()->role !== 'admin')) {
            abort(403, 'This listing is pending verification.');
        }

        // Fetch all blocked date ranges (Pending, Confirmed, or Completed)
        $bookedDates = Booking::where('apartment_id', $id)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->get(['check_in', 'check_out'])
            ->map(function($booking) {
                return [
                    'from' => $booking->check_in,
                    'to' => $booking->check_out
                ];
            });

        return view('apartments.show', compact('apartment', 'bookedDates'));
    }
}