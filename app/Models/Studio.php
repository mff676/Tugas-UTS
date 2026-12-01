<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $table = 'studios';
    public $timestamps = false;

    protected $fillable = [
        'studio_name',
        'studio_type',
        'total_rows',
        'seats_per_row',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'studio_id', 'id');
    }
}
