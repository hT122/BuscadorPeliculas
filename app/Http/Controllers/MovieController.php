<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    // BUSCADOR: Pide las pelis a la API de TMDB
    public function search(Request $request)
    {
        $movies = [];
        $search = $request->input('query');

        if ($search) {
            $response = Http::get('https://api.themoviedb.org/3/search/movie', [
                'api_key' => env('TMDB_TOKEN'),
                'query' => $search,
                'language' => 'es-ES',
            ]);

            if ($response->successful()) {
                $movies = $response->json()['results'];
            }
        }

        return view('movies.search', compact('movies', 'search'));
    }

    // GUARDAR: Mete la reseña en MySQL
    public function store(Request $request)
    {
        $request->validate([
            'tmdb_id' => 'required',
            'title' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'tmdb_id' => $request->tmdb_id,
            'title' => $request->title,
            'poster_path' => $request->poster_path,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', '¡Reseña guardada correctamente!');
    }

    // ELIMINAR: Borra la reseña de la base de datos
    public function destroy(Review $review)
    {
        // Seguridad: Solo el dueño de la reseña puede borrarla
        if ($review->user_id !== Auth::id()) {
            return back()->with('error', 'No tienes permiso para borrar esta reseña.');
        }

        $review->delete();

        return back()->with('success', 'Reseña eliminada correctamente.');
    }
}
