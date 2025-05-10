<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorshipSchedule extends Model
{
    //
    protected $fillable=['mentor_profile_id','schedule_date'];

    protected $hidden=['created_at','updated_at'];

    // relationship with mentor profile
    public function mentorProfile(){
        return $this->belongsTo(MentorProfile::class,'mentor_profile_id');
    }


    //make one to amny relationship with schedule time slot
    public function scheduleTimeSlots(){
        return $this->hasMany(ScheduleTimeSlot::class,'mentorship_schedule_id');
    }


    public function bookings(){
        return $this->hasMany(Booking::class,'mentor_schedule_id');
    }
}
