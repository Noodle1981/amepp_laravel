<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficio extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'flyer_imagen_url',
        'fecha_vigencia_desde',
        'fecha_vigencia_hasta',
        'como_acceder',
        'condiciones',
        'proveedor',
        'orden',
        'esta_activo',
        'activo',
        'created_by',
    ];

    protected $casts = [
        'fecha_vigencia_desde' => 'date',
        'fecha_vigencia_hasta' => 'date',
        'esta_activo' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($beneficio) {
            if (auth()->check()) {
                $beneficio->created_by = auth()->id();
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
