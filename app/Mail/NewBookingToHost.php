<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // Add this
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewBookingToHost extends Mailable implements ShouldQueue // Add this
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function build()
{
    // Changed subject to be more neutral to avoid spam filters
    return $this->subject('Reservation Alert for ' . $this->booking->apartment->name)
                ->view('emails.new_booking_host');
}
}