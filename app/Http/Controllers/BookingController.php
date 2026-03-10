<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Booking;
use App\Mail\NewBookingToHost;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    /**
     * Handle the booking request.
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $apartment = Apartment::with('user')->findOrFail($id);
        
        // Normalize to 12 PM for consistency
        $checkIn = \Carbon\Carbon::parse($request->check_in)->setTime(12, 0, 0);
        $checkOut = \Carbon\Carbon::parse($request->check_out)->setTime(12, 0, 0);

        // Final backend check for double booking (in case someone manually bypasses Flatpickr)
        $exists = Booking::where('apartment_id', $id)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);
            })->exists();

        if ($exists) {
            return back()->with('error', 'The selected dates have just been reserved. Please try another range.');
        }

        $nights = $checkIn->diffInDays($checkOut);
        if ($nights < 1) $nights = 1;
        $totalPrice = $nights * $apartment->price_per_night;

        $booking = Booking::create([
            'apartment_id' => $apartment->id,
            'user_id' => \Auth::id(),
            'guest_name' => \Auth::user()->name,
            'guest_email' => \Auth::user()->email,
            'check_in' => $checkIn->toDateString(),
            'check_out' => $checkOut->toDateString(),
            'total_nights' => $nights,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        if ($apartment->user) {
            \Illuminate\Support\Facades\Mail::to($apartment->user->email)->send(new \App\Mail\NewBookingToHost($booking));
        }

        return redirect()->route('bookings.success', $booking->id);
    }

    public function success($id)
    {
        $booking = Booking::where('id', $id)->where('user_id', Auth::id())->with('apartment')->firstOrFail();
        return view('pages.booking-success', compact('booking'));
    }

    public function uploadReceipt(Request $request, $id)
    {
        $request->validate(['receipt' => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120']);
        $booking = Booking::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($request->hasFile('receipt')) {
            $path = $request->file('receipt')->store('receipts', 'public');
            $booking->update(['receipt_path' => $path]);
        }

        return redirect()->route('user.dashboard')->with('success', 'Receipt uploaded! Check-in starts at 12:00 PM.');
    }
}