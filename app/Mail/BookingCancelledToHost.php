<?php
namespace App\Mail;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingCancelledToHost extends Mailable implements ShouldQueue {
    use Queueable, SerializesModels;
    public $booking;
    public function __construct(Booking $booking) { $this->booking = $booking; }
    public function build() { return $this->subject('Cancellation Notice: ' . $this->booking->apartment->name)->view('emails.booking_cancelled_host'); }
}