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
        Schema::create('viajes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('flyer_imagen_url')->nullable();
            $table->date('fecha_inicio_viaje');
            $table->date('fecha_fin_viaje')->nullable();
            $table->integer('duracion_dias')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->string('moneda', 10)->default('ARS');
            $table->string('destino_principal', 150)->nullable();
            $table->integer('capacidad_maxima')->nullable();
            $table->string('estado')->default('PROXIMAMENTE'); // PROXIMAMENTE, VIGENTE, COMPLETO, FINALIZADO, CANCELADO
            $table->text('itinerario')->nullable();
            $table->text('incluye')->nullable();
            $table->text('no_incluye')->nullable();
            $table->text('requisitos_viaje')->nullable();
            $table->text('notas_adicionales')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->boolean('es_destacado')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viajes');
    }
};
