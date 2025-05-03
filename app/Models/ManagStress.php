<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagStress extends Model
{
    //
    protected $fillable =['title','status'];
    protected $table = 'manag_stresses';
}
