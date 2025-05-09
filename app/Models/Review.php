<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    //

    protected $fillable = ["user_id","mentor_id","rating","review"];
    public function mentee(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function mentor(){
        return $this->belongsTo(MentorProfile::class, 'mentor_id');
    }
}
