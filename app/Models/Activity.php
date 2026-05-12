<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    'user_id',
    'title',
    'description',
    'thumbnail',
    'date_start',
    'date_end',
    'time_start',
    'time_end',
    'location',
    'actived'
];

    protected $casts = [
    'date_start' => 'datetime',
    'date_end'   => 'datetime',
    'time_start' => 'datetime:H:i',
    'time_end'   => 'datetime:H:i',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
