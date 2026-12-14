<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Magazine extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'magazine_date' => 'date',
    ];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];
}
