<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    use HasFactory;

    // ESTO ES LO QUE TE FALTA:
    protected $fillable = [
        'name',
        'picture',
        'description'
    ];

    // Tu relación con las películas que hicimos antes
    public function movieSeries()
    {
        return $this->belongsToMany(MovieSeries::class, 'character_movie_series');
    }
}
