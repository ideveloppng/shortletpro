<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Apartment;
use App\Models\Dispute;
use App\Models\DisputeMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmedToGuest; // IMPORT THE MAIL CLASS

class BookingController extends Controller
{
    /**
     * Display the host's bookings categorized by status.
     */
    public function index()
    {
        $hostId = Auth::id();

        $activeBookings = Booking::whereHas('apartment', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        })
        ->whereIn('status', ['pending', 'confirmed'])
        ->with('apartment')
        ->latest()->get();

        $cancelledBookings = Booking::whereHas('apartment', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        })
        ->where('status', 'cancelled')
        ->with('apartment')
        ->latest()->get();

        $historyBookings = Booking::whereHas('apartment', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        })
        ->where('status', 'completed')
        ->with('apartment')
        ->latest()->get();

        return view('host.bookings.index', compact('activeBookings', 'cancelledBookings', 'historyBookings'));
    }

    /**
     * Confirm a guest's payment and trigger confirmation email.
     */
    public function confirmPayment($id)
    {
        $booking = Booking::where('id', $id)->whereHas('apartment', function ($q) {
            $q->where('user_id', Auth::id());
        })->firstOrFail();

        // 1. Update status in database
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed'
        ]);

        // 2. TRIGGER EMAIL TO GUEST (Using the guest_email from the booking)
        Mail::to($booking->guest_email)->send(new BookingConfirmedToGuest($booking));

        return back()->with('success', 'Stay approved! The guest has been notified via email.');
    }

    /**
     * Show detailed information about a specific booking.
     */
    public function show($id)
    {
        $booking = Booking::where('id', $id)
            ->whereHas('apartment', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->with(['apartment', 'user', 'disputes']) 
            ->firstOrFail();

        return view('host.bookings.show', compact('booking'));
    }

    /**
     * Support System: List all disputes.
     */
    public function disputes()
    {
        $hostId = Auth::id();
        $disputes = Dispute::whereHas('booking.apartment', function ($q) use ($hostId) {
            $q->where('user_id', $hostId);
        })->with(['booking.apartment', 'user'])->latest()->get();

        return view('host.disputes.index', compact('disputes'));
    }

    /**
     * Support System: View a specific dispute chat.
     */
    public function showDispute($id)
    {
        $dispute = Dispute::where('id', $id)
            ->whereHas('booking.apartment', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->with(['booking.apartment', 'messages.user', 'user'])
            ->firstOrFail();

        return view('host.disputes.show', compact('dispute'));
    }

    /**
     * Support System: Host reply to a dispute.
     */
    public function replyDispute(Request $request, $id)
    {
        $request->validate(['message' => 'required|string']);
        $dispute = Dispute::where('id', $id)->whereHas('booking.apartment', function ($q) {
                $q->where('user_id', Auth::id());
            })->firstOrFail();

        if ($dispute->status === 'resolved') {
            return back()->with('error', 'This dispute is closed.');
        }

        DisputeMessage::create([
            'dispute_id' => $dispute->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Reply sent to guest.');
    }
}