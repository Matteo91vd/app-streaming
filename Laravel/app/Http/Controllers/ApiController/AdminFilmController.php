<?php

namespace App\Http\Controllers\ApiController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Film;

class AdminFilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // recupero tutti i film dal db
        $allFilm = Film::all();

        // controllo se la collezione di film è vuota
        if ($allFilm->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Nessun film trovato'
            ], 404);
        }

        //responso finale
        return response()->json([
                'success' => true,
                'message' => 'Tutti i film sono stati recuperati con successo',
                'total' => $allFilm->count(),
                'data' => $allFilm
            ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'genre' => 'required|array',
            'genre.*' => 'string|in:action,comedy,drama,horror,sci-fi,thriller,romance,adventure,animation,documentary',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'director' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'poster_image' => 'required|string|max:500',
            'backdrop_image' => 'required|string|max:500',
            'rating' => 'required|numeric|between:0,5',
            'duration' => 'required|string|max:50',
            'price' => 'required|numeric|min:0|max:99.99',
            'is_premium' => 'required|boolean',
            'is_free' => 'required|boolean',
            'trailer_url' => 'nullable|string|url|max:500',
            'categories' => 'required|array',
            'categories.*' => 'string|in:trending,new-releases,popular,award-winning,classic,family-friendly',
            'slug' => 'required|string|max:255|unique:films,slug'
        ]);

        try {
            // salvataggio nuovo film su db
            $newFilm = Film::create($validatedData);

            // responso finale
            return response()->json([
            'success' => true,
            'message' => 'Nuovo film aggiunto',
            'data' => $newFilm
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore interno al server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // recupero film dal db
        $film = Film::find($id);

        // gestione se film non esiste
        if (!$film) {
            return response()->json([
                'success' => false,
                'message' => 'Film non trovato'
            ], 404);
        }

        //responso finale
        return response()->json([
                'success' => true,
                'message' => 'Film recuperato con successo',
                'data' => $film
            ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validazione dati
        $validatedData = $request->validate([
            'type' => 'required|string',
            'genre' => 'required|array',
            'genre.*' => 'string|in:action,comedy,drama,horror,sci-fi,thriller,romance,adventure,animation,documentary',
            'description' => 'required|string|min:10',
            'poster_image' => 'required|string|max:500',
            'backdrop_image' => 'required|string|max:500',
            'rating' => 'required|numeric|between:0,5',
            'price' => 'required|numeric|min:0|max:99.99',
            'is_premium' => 'required|boolean',
            'is_free' => 'required|boolean',
            'trailer_url' => 'nullable|string|url|max:500',
            'categories' => 'required|array',
            'categories.*' => 'string|in:trending,new-releases,popular,award-winning,classic,family-friendly',
            'slug' => 'required|string|max:255|unique:films,slug,' . $id
        ]);

        try {
            // recupero film da db
            $updatedFilm = Film::find($id);

            // controllo film se esiste
            if (!$updatedFilm) {
                return response()->json([
                    'success' => false,
                    'message' => 'Film non trovato'
                ], 404);
            }

            // modifica film
            $updatedFilm->update($validatedData);

            // responso finale
            return response()->json([
                'success' => true,
                'message' => 'Film modificato correttamente',
                'data' => $updatedFilm->fresh()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore interno al server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
        // ricerca film su db
        $film = Film::find($id);

        // controllo film se esiste
        if (!$film) {
            return response()->json([
                'success' => false,
                'message' => 'Film non trovato'
            ], 404);
        }

        // eliminazione film
        $film->delete();

        // responso eliminazione
        return response()->json([
           'success' => true,
           'message' => 'Film eliminato con successo'
        ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore interno al server',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
