<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConflictWithColleague extends Model
{
    //
    protected $fillable =['title','status'];
    protected $hidden=['created_at','updated_at'];
}
