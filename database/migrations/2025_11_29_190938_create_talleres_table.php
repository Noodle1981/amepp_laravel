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
        Schema::create('talleres', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('flyer_imagen_url')->nullable();
            $table->dateTime('fecha_taller')->nullable();
            $table->string('duracion', 100)->nullable();
            $table->string('lugar')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->string('moneda', 10)->default('ARS');
            $table->integer('cupos_disponibles')->nullable();
            $table->string('enlace_inscripcion')->nullable();
            $table->integer('orden')->default(0);
            $table->boolean('esta_activo')->default(true);
            $table->string('slug')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talleres');
    }
};
