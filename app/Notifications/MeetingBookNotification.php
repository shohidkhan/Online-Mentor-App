<?php

namespace App\Notifications;

use App\Mail\MeetingBookMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;

class MeetingBookNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $mentorName;
    public $meetingStart;
    public $meetingEnd;
    public $meetingDate;
    public $fee;
    public $message;
    public $channel;
    public $mentee;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        $mentorName = null,
        $meetingStart = null,
        $meetingEnd = null,
        $meetingDate = null,
        $fee = null,
        $message = null,
        array $channel = ['database'],
        $mentee = null
    ) {
        $this->mentorName = $mentorName;
        $this->meetingStart = $meetingStart;
        $this->meetingEnd = $meetingEnd;
        $this->meetingDate = $meetingDate;
        $this->fee = $fee;
        $this->message = $message;
        $this->channel = $channel;
        $this->mentee = $mentee;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Determine delivery channel based on the 'channel' parameter.
        return $this->channel;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable)
    {
        // If the channel is 'mail', send an email notification.
      
            return (new MeetingBookMail(
                $this->mentorName,
                $this->meetingStart,
                $this->meetingEnd,
                $this->meetingDate,
                $this->fee,
                $this->message,
                $notifiable->name
            ))->to($notifiable->email);
 
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable)
    {
        // If the channel is 'database', return data to store in the database.
       
            if($this->channel==['database']){
                return [
                    'mentee_name' => $this->mentee,
                    'mentor_name' => $notifiable->name,
                    'meeting_start' => $this->meetingStart,
                    'meeting_end' => $this->meetingEnd,
                    'meeting_date' => $this->meetingDate,
                    'message' => $this->message,
                    'fee' => $this->fee,
                ];
            }else{
                return [];
            }
    }
}
