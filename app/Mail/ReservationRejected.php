<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;
    public $reason;

    public function __construct($reservation, $reason = null)
    {
        $this->reservation = $reservation;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this->subject('Reservasi Anda Ditolak')
                    ->view('emails.reservation_rejected');
    }
}
