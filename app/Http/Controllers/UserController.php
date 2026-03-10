<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Dispute;
use App\Models\DisputeMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Display the Customer Dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        $upcoming = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->with(['apartment', 'disputes'])
            ->latest()->get();

        $past = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with(['apartment', 'disputes'])
            ->latest()->get();

        $cancelled = Booking::where('user_id', $user->id)
            ->where('status', 'cancelled')
            ->with('apartment')->latest()->get();

        return view('user.dashboard', compact('upcoming', 'past', 'cancelled', 'user'));
    }

    /**
     * The logic that handles the "Report Issue" form submission.
     */
    public function storeDispute(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Security: Ensure this booking actually belongs to the logged-in user
        $booking = Booking::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        // Prevent multiple OPEN tickets for the same booking
        $hasOpenDispute = Dispute::where('booking_id', $id)->where('status', 'open')->exists();
        if ($hasOpenDispute) {
            return back()->with('error', 'You already have an active ticket for this booking.');
        }

        // 1. Create the Dispute
        $dispute = Dispute::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'status' => 'open',
        ]);

        // 2. Create the first message
        DisputeMessage::create([
            'dispute_id' => $dispute->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back()->with('success', 'Support ticket opened. The host has been notified.');
    }

    public function showDispute($id)
    {
        $dispute = Dispute::where('id', $id)->where('user_id', Auth::id())->with(['booking.apartment', 'messages.user'])->firstOrFail();
        return view('user.disputes.show', compact('dispute'));
    }

    public function replyDispute(Request $request, $id)
    {
        $request->validate(['message' => 'required|string']);
        $dispute = Dispute::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        DisputeMessage::create(['dispute_id' => $dispute->id, 'user_id' => Auth::id(), 'message' => $request->message]);
        return back()->with('success', 'Reply sent.');
    }

    public function resolveDispute($id)
    {
        $dispute = Dispute::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $dispute->update(['status' => 'resolved']);
        return redirect()->route('user.dashboard')->with('success', 'Issue marked as resolved.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $user->update($request->validate(['name' => 'required|string|max:255', 'phone' => 'nullable|string|max:20']));
        return back()->with('success', 'Profile updated.');
    }

    public function cancelBooking($id)
    {
        $booking = Booking::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($booking->created_at->diffInHours(now()) >= 24) return back()->with('error', 'Window expired.');
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }

    public function support() { return view('user.support'); }
}