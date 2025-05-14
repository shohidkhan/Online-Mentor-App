<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeTeach extends Model
{
    //

    protected  $fillable=[
        'title','sta'
    ];

    protected $hidden=['created_at','updated_at'];


    public function menteeProfile(){
        return $this->hasMany(MenteeProfile::class,'grade_teach_id');
    }

    public function mentorProfile(){
        return $this->hasMany(MentorProfile::class,'grade_teach_id');
    }
}
