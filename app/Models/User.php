<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    use HasFactory;

    // Estos son los campos que permitimos llenar masivamente
    protected $fillable = ['name', 'picture', 'description'];

    // Relación: Un personaje aparece en muchas Películas/Series
    public function movieSeries()
    {
        // 'character_movie_series' es el nombre de la tabla pivote que creamos
        return $this->belongsToMany(MovieSeries::class, 'character_movie_series');
    }
}