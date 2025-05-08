<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorTopic extends Model
{
    //

    protected $fillable =[
        "mentor_profile_id","title","topic"
    ];

    protected $hidden=['created_at','updated_at'];

    public function mentorProfile()
    {
        return $this->belongsTo(MentorProfile::class);
    }
}
