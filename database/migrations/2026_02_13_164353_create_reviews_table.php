<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SOLO UNA VEZ
        Schema::create('reviews', function (Blueprint $table) {
            $table->id(); // ID de la reseña

            // Relación con el usuario
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Datos de la película (API)
            $table->string('tmdb_id');    // ID de la peli
            $table->string('title');      // Título
            $table->string('poster_path')->nullable(); // Foto

            // Datos de la reseña
            $table->text('comment');      // Opinión
            $table->integer('rating');    // Puntuación

            $table->timestamps(); // Fechas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
