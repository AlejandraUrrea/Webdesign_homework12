<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\MovieSeries;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    // GET: api/personajes (Ver todos)
    public function index()
    {
        return response()->json(Character::with('movieSeries')->get(), 200);
    }

    // POST: api/personajes (Crear uno nuevo)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'picture' => 'required|string',
            'description' => 'required|string',
            'movie_ids' => 'required|array'
        ]);

        $character = Character::create($request->only(['name', 'picture', 'description']));

        // Asociamos con las películas en la tabla pivote
        $character->movieSeries()->attach($request->movie_ids);

        return response()->json($character->load('movieSeries'), 201);
    }

    // GET: api/personajes/{id} (Ver uno solo)
    public function show($id)
    {
        $character = Character::with('movieSeries')->find($id);

        if (!$character) {
            return response()->json(['message' => 'Personaje no encontrado'], 404);
        }

        return response()->json($character, 200);
    }

    // PUT: api/personajes/{id} (Actualizar)
    public function update(Request $request, $id)
    {
        $character = Character::find($id);

        if (!$character) {
            return response()->json(['message' => 'Personaje no encontrado'], 404);
        }

        // Actualizamos los datos básicos
        $character->update($request->all());

        // Si envías nuevos IDs de películas, actualizamos la relación
        if ($request->has('movie_ids')) {
            $character->movieSeries()->sync($request->movie_ids);
        }

        return response()->json($character->load('movieSeries'), 200);
    }

    // DELETE: api/personajes/{id} (Borrar)
    public function destroy($id)
    {
        $character = Character::find($id);

        if (!$character) {
            return response()->json(['message' => 'Personaje no encontrado'], 404);
        }

        $character->delete();

        return response()->json(['message' => 'Personaje eliminado correctamente'], 200);
    }
}