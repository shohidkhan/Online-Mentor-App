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
}
