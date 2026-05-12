<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
    'domicile',
    'interest',
    'birth_date',
    'profession',
    'institute',
    'gender',
    'phone',
    'profile_photo',
    'description',
    'cv',
];


    public function user()
    {
        return $this->hasOne(User::class);
    }
}
