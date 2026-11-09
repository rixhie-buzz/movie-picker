<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'user_id',
        'tmdb_movie_id',
        'title',
        'poster_path',
        'rating',
        'review'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}