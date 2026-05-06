<?php

namespace App\Http\Controllers;

use App\Models\MovieSeries;
use Illuminate\Http\Request;

class MovieSeriesController extends Controller
{
    // GET: api/producciones (Ver todas las películas/series)
    public function index()
    {
        // Cargamos también los personajes que pertenecen a cada película
        return response()->json(MovieSeries::with('characters')->get(), 200);
    }

    // POST: api/producciones (Crear una nueva)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'classification' => 'required|string',
            'release_date' => 'required|date',
            'review' => 'required|string',
            'season' => 'nullable|integer'
        ]);

        $movie = MovieSeries::create($validated);

        return response()->json($movie, 201);
    }

    // GET: api/producciones/{id} (Ver una sola película a detalle)
    public function show($id)
    {
        $movie = MovieSeries::with('characters')->find($id);

        if (!$movie) {
            return response()->json(['message' => 'Producción no encontrada'], 404);
        }

        return response()->json($movie, 200);
    }
}