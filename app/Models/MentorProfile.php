<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorProfile extends Model
{
    //
    protected $guarded = [];


    protected $hidden=['created_at','updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }
    public function classManagement()
    {
        return $this->belongsTo(ClassManagement::class);
    }
    public function parentCommunication()
    {
        return $this->belongsTo(ParentCommunication::class);
    }
    public function workLifeBalance()
    {
        return $this->belongsTo(WorkLifeBalance::class);
    }
    public function managingStress()
    {
        return $this->belongsTo(ManagingStress::class);
    }
    public function conflictWithColleagues()
    {
        return $this->belongsTo(ConflictWithColleague::class);
    }
    

    // make one to many relationship with mentorship schedule
    public function mentorshipSchedules()
    {
        return $this->hasMany(MentorshipSchedule::class);
    }

    //make one to many relationship with mentor topic
    public function mentorTopics()
    {
        return $this->hasMany(MentorTopic::class);
    }

    public function reviews(){
        return $this->hasMany(Review::class,'mentor_id','id');
    }

    public function Bookings(){
        return $this->hasMany(Booking::class,'mentor_id','id');
    }

    public function gradeTeach(){
        return $this->belongsTo(GradeTeach::class);
    }
}
