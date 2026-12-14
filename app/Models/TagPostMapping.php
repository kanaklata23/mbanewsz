<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagPostMapping extends Model
{
    use HasFactory;
    public $timestamps = false;

    public function tags(){
        return $this->BelongsTo(Tag::class, 'tag_id');
    }
}
