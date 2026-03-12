<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BookingAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $booking;
    public $schedule;
    public $student;
   

    /**
     * Create a new message instance.
     */
    public function __construct($booking, $schedule)
    {
        $this->booking = $booking;
        $this->schedule = $schedule;
        $this->student = $booking->student;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Konfirmasi Booking Laboratorium')
            ->markdown('emails.booking_admin')
            ->with([
                'booking' => $this->booking,
                'schedule' => $this->schedule,
                'student' => $this->student,
            ]);
    }
}
