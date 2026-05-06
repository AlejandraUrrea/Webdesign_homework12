<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovieSeries extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'classification', 
        'release_date', 
        'review', 
        'season'
    ];

    // Relación: Una película tiene muchos Personajes
    public function characters()
    {
        return $this->belongsToMany(Character::class, 'character_movie_series');
    }
}
