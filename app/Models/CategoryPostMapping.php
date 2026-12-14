<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryPostMapping extends Model
{
    use HasFactory;
    public $timestamps = false;

    function category(){
        return $this->belongsTo(Category::class,'categories_id');
    }	
}