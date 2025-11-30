<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Taller extends Model
{
    use HasFactory;
    
    protected $table = 'talleres';

    protected $fillable = [
        'titulo',
        'descripcion',
        'flyer_imagen_url',
        'fecha_taller',
        'duracion',
        'lugar',
        'costo',
        'moneda',
        'cupos_disponibles',
        'enlace_inscripcion',
        'orden',
        'esta_activo',
        'slug',
        'activo',
        'created_by',
    ];

    protected $casts = [
        'fecha_taller' => 'datetime',
        'esta_activo' => 'boolean',
        'fecha_hora' => 'datetime',
        'activo' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($taller) {
            if (auth()->check()) {
                $taller->created_by = auth()->id();
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
