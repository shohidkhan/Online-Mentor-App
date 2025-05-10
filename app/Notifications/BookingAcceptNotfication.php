<?php

namespace App\Notifications;

use App\Mail\BookingAcceptMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingAcceptNotfication extends Notification implements ShouldQueue
{
    use Queueable;


    public $mentor_name;
    public $start_time;
    public $end_time;
    public $schedule_date;
    public $meet_link;
    public $message;
    /**
     * Create a new notification instance.
     */
    public function __construct($mentor_name=null,$start_time=null,$end_time=null,$schedule_date=null,$meet_link=null,$message=null)
    {
        $this->mentor_name = $mentor_name;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->schedule_date = $schedule_date;
        $this->meet_link = $meet_link;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable)
    {  
        return (new BookingAcceptMail(
            $notifiable->name,
            $this->mentor_name,
            $this->start_time,
            $this->end_time,
            $this->schedule_date,
            $this->meet_link,
            $this->message,
        ))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            "mentor_name"=>$this->mentor_name,
            "start_time"=>$this->start_time,
            "end_time"=>$this->end_time,
            "schedule_date"=>$this->schedule_date,
            "meet_link"=>$this->meet_link,
            "message"=>$this->message,
        ];
    }
}
