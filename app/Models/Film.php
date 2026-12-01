<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $table = 'films';

    protected $fillable = [
        'title',
        'genre',
        'duration_minutes',
        'age_rating',
        'synopsis',
        'poster_url',
        'status',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'film_id', 'id');
    }
}
