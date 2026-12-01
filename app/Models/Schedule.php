<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';
    public $timestamps = false;

    protected $fillable = [
        'film_id',
        'studio_id',
        'show_date',
        'show_time',
        'ticket_price',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class, 'film_id', 'id');
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'studio_id', 'id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'schedule_id', 'id');
    }

    public function bookingSeats()
    {
        return $this->hasMany(BookingSeat::class, 'schedule_id', 'id');
    }
}
