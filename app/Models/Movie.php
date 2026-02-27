<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Factories\HasFactory;

class Movie extends Model
{
    // HasFactory;
    protected $fillable=[
    'title',
    'director',
    'release_year',
    'rating'
    ];
}
