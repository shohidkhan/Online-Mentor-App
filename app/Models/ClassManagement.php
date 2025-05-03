<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassManagement extends Model
{
    //
    protected $fillable =['title','status'];

    //define the table name
    protected $table = 'class_managements';
}
