<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'flyer_imagen_url',
        'fecha_publicacion',
        'enlace_mas_info',
        'orden',
        'esta_activo',
        'activo', // Added
        'created_by', // Added
        'slug',
    ];

    protected $casts = [
        'fecha_publicacion' => 'date',
        'activo' => 'boolean', // Changed from 'esta_activo'
    ];

    protected static function booted()
    {
        static::creating(function ($servicio) {
            if (auth()->check()) {
                $servicio->created_by = auth()->id();
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
