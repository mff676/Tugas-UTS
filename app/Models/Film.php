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

    /**
     * URL poster film. Mengembalikan null jika file belum ada,
     * supaya tampilan bisa memakai gambar pengganti.
     */
    public function getPosterSrcAttribute(): ?string
    {
        if ($this->poster_url && file_exists(public_path('uploads/posters/' . $this->poster_url))) {
            return asset('uploads/posters/' . $this->poster_url);
        }

        return null;
    }
}