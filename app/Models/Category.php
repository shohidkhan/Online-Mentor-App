<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    
    protected $fillable=['name','status'];

    protected $hidden=['created_at','updated_at'];


    public function userCategories()
    {
        return $this->hasMany(UserCategory::class);
    }
}
