<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illiminate\Foundation\Auth\Comment as Authenticatable;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'body',

    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
