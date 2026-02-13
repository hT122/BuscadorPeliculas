<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // ESTO ES LO QUE NECESITAS PARA QUE NO DE ERROR AL GUARDAR
    protected $fillable = [
        'user_id',
        'tmdb_id',
        'title',
        'poster_path',
        'rating',
        'comment'
    ];

    // Relación inversa: Una reseña pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
