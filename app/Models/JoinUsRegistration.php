<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JoinUsRegistration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'join_us_registrations';

    public $timestamps = false;
}