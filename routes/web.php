<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Review;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Página principal: Te manda directamente al buscador
Route::get('/', [MovieController::class, 'search'])->name('movies.search');

// 2. Buscador de películas (Acceso público para ver, pero no para guardar)
Route::get('/search', [MovieController::class, 'search'])->name('movies.search');

// 3. RUTAS PROTEGIDAS (Solo para usuarios logueados)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::delete('/reviews/{review}', [MovieController::class, 'destroy'])->name('reviews.destroy');

    // Panel de Control: Muestra las películas que TÚ has guardado
    Route::get('/dashboard', function () {
        $myReviews = Review::where('user_id', Auth::id())->get();
        return view('dashboard', compact('myReviews'));
    })->name('dashboard');

    // Guardar una nueva reseña en la base de datos
    Route::post('/reviews', [MovieController::class, 'store'])->name('reviews.store');

    // Gestión del Perfil de usuario (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Carga las rutas de autenticación (Login, Registro, etc.)
require __DIR__.'/auth.php';

