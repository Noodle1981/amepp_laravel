<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'flyer_imagen_url',
        'fecha_inicio_viaje',
        'fecha_fin_viaje',
        'duracion_dias',
        'precio',
        'moneda',
        'destino_principal',
        'capacidad_maxima',
        'estado',
        'itinerario',
        'incluye',
        'no_incluye',
        'requisitos_viaje',
        'notas_adicionales',
        'slug',
        'es_destacado',
        'created_by',
    ];

    protected $casts = [
        'fecha_inicio_viaje' => 'date',
        'fecha_fin_viaje' => 'date',
        'es_destacado' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($viaje) {
            if (auth()->check()) {
                $viaje->created_by = auth()->id();
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
