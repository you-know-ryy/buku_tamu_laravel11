<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ReservationApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;
    public $qrPath;

    /**
     * Create a new message instance.
     *
     * @param  mixed  $reservation
     * @param  string  $qrPath
     */
    public function __construct($reservation, $qrPath)
    {
        $this->reservation = $reservation;
        $this->qrPath = $qrPath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $fullPath = storage_path('app/public/' . $this->qrPath);
        
        return $this->subject('Reservasi Anda Telah Disetujui')
                    ->view('emails.reservation_approved')
                    ->with([
                        'reservation' => $this->reservation,
                        'qrPath' => $this->qrPath,
                    ])
                    ->attach($fullPath, [
                        'as' => 'qr-code-reservasi.png',
                        'mime' => 'image/png',
                    ]);
    }
}