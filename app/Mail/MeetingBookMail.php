<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MeetingBookMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mentorName;
    public $meetingStart;
    public $meetingEnd;
    public $meetingDate;
    public $fee;
    public $mentee;

    /**
     * Create a new message instance.
     */
    public $customMessage; // <- changed name

public function __construct($mentorName = null, $meetingStart = null, $meetingEnd = null, $meetingDate = null, $fee = null, $customMessage = null, $mentee = null)
{
    $this->mentorName = $mentorName;
    $this->meetingStart = $meetingStart;
    $this->meetingEnd = $meetingEnd;
    $this->meetingDate = $meetingDate;
    $this->fee = $fee;
    $this->customMessage = $customMessage; // <- changed assignment
    $this->mentee = $mentee;
}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Meeting Booking Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.booking_mail',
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
