<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    //

    protected $fillable =['title','status'];
    // assign table name
    protected $table = 'curriculums';
    protected $hidden=['created_at','updated_at'];
}
