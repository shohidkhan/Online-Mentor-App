<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingAcceptMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

     public $mentor_name;
    public $start_time;
    public $end_time;
    public $schedule_date;
    public $meet_link;
    public $customMessage;
    public $mentee_name;

    public function __construct($mentee_name=null,$mentor_name=null,$start_time=null,$end_time=null,$schedule_date=null,$meet_link=null,$customMessage=null)
    {
        $this->mentor_name = $mentor_name;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->schedule_date = $schedule_date;
        $this->meet_link = $meet_link;
        $this->customMessage = $customMessage;
        $this->mentee_name= $mentee_name;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Booked Meeting Accepted Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.booking_accept_mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
