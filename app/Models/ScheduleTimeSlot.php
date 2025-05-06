<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleTimeSlot extends Model
{
    //

    protected $fillable=['mentorship_schedule_id','start_time','end_time'];
    // relationship with mentorship schedule
    public function mentorshipSchedule(){
        return $this->belongsTo(MentorshipSchedule::class,'mentorship_schedule_id');
    }
}
