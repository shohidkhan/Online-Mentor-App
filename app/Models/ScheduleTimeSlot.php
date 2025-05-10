<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleTimeSlot extends Model
{
    //

    protected $fillable=['mentorship_schedule_id','start_time','end_time'];
    protected $hidden=['created_at','updated_at'];
    // relationship with mentorship schedule
    public function mentorshipSchedule(){
        return $this->belongsTo(MentorshipSchedule::class,'mentorship_schedule_id');
    }

    public function booking(){
        return $this->hasOne(Booking::class,'time_slot_id');
    }
}
