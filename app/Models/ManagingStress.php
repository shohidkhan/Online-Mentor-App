<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagingStress extends Model
{
    //
    protected $fillable = [
        'title',
        'status',
    ];

    protected $hidden=['created_at','updated_at'];
}
