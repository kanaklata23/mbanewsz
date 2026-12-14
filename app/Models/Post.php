<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;
    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    function categoryMapping()
    {
        return $this->hasMany(CategoryPostMapping::class, 'posts_id')->where('is_active', 1);
    }

    function authorMapping()
    {
        return $this->hasMany(AuthorPostMapping::class, 'posts_id')->where('is_active', 1);
    }

    function tagMapping()
    {
        return $this->hasMany(TagPostMapping::class, 'posts_id')->where('is_active', 1);
    }

    function reviewMapping(){
        return $this->hasMany(PostReview::class, 'posts_id');
    }
}
