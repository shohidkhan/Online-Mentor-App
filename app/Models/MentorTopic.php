<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorTopic extends Model
{
    //

    protected $fillable =[
        "mentor_profile_id","title","topic"
    ];

    public function mentorProfile()
    {
        return $this->belongsTo(MentorProfile::class);
    }
}
