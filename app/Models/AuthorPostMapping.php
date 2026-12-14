<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuthorPostMapping extends Model
{
    use HasFactory;
    public $timestamps = false;

    public function authors()
    {
        return $this->BelongsTo(Author::class, 'author_id');
    }
}
