<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Noticia extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'resumen',
        'contenido_completo',
        'flyer_imagen_url',
        'fecha_publicacion',
        'categoria_noticia',
        'fuente',
        'enlace_externo',
        'es_destacada',
        'esta_publicada',
        'slug',
        'created_by',
    ];

    protected $casts = [
        'fecha_publicacion' => 'date',
        'es_destacada' => 'boolean',
        'esta_publicada' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($noticia) {
            if (auth()->check()) {
                $noticia->created_by = auth()->id();
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
