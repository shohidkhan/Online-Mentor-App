<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded=[];

    public function mentee(){
        return $this->belongsTo(User::class,"user_id",'id');
    }

    public function mentor(){
        return $this->belongsTo(MentorProfile::class,'mentor_id');
    }

    public function timeSlot(){
        return $this->belongsTo(ScheduleTimeSlot::class,'time_slot_id');
    }
}
