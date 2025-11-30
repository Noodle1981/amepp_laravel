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
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('resumen')->nullable();
            $table->text('contenido_completo');
            $table->string('flyer_imagen_url')->nullable();
            $table->date('fecha_publicacion');
            $table->string('categoria_noticia', 100)->nullable();
            $table->string('fuente')->nullable();
            $table->string('enlace_externo')->nullable();
            $table->boolean('es_destacada')->default(false);
            $table->boolean('esta_publicada')->default(true);
            $table->string('slug')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};
