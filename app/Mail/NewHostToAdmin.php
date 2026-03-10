<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewHostToAdmin extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    // Must be public so the view can see it
    public $user; 

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('New Host Registration Alert')
                    ->view('emails.new_host_admin');
    }
}