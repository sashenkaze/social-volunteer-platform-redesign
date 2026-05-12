<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'comment',
        'rating',
    ];

    protected $table = 'feedbacks';

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
