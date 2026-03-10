<?php
namespace App\Mail;
use App\Models\Apartment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyApprovedToHost extends Mailable implements ShouldQueue {
    use Queueable, SerializesModels;
    public $apartment;
    public function __construct(Apartment $apartment) { $this->apartment = $apartment; }
    public function build() { return $this->subject('Listing Live: ' . $this->apartment->name)->view('emails.property_approved_host'); }
}