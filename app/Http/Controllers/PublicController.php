<?php

namespace App\Http\Controllers;

use App\Models\Beneficio;
use App\Models\Noticia;
use App\Models\Servicio;
use App\Models\Taller;
use App\Models\Viaje;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        // For the home page, we might want to show featured news or upcoming trips
        $noticiasDestacadas = Noticia::where('esta_publicada', true)
            ->where('es_destacada', true)
            ->orderBy('fecha_publicacion', 'desc')
            ->take(3)
            ->get();

        return view('index', compact('noticiasDestacadas'));
    }

    public function talleres()
    {
        $talleres = Taller::where('esta_activo', true)
            ->orderBy('orden')
            ->orderBy('fecha_taller', 'asc')
            ->get();

        return view('talleres', compact('talleres'));
    }

    public function viajes()
    {
        $viajes = Viaje::where('esta_activo', true)
            ->orderBy('orden')
            ->orderBy('fecha_salida', 'asc')
            ->get();

        return view('viajes', compact('viajes'));
    }

    public function servicios()
    {
        $servicios = Servicio::where('esta_activo', true)
            ->orderBy('orden')
            ->get();

        return view('servicios', compact('servicios'));
    }

    public function beneficios()
    {
        $beneficios = Beneficio::where('esta_activo', true)
            ->orderBy('orden')
            ->get();

        return view('beneficios', compact('beneficios'));
    }

    public function noticias()
    {
        $noticias = Noticia::where('esta_publicada', true)
            ->orderBy('fecha_publicacion', 'desc')
            ->paginate(10);

        return view('noticias', compact('noticias')); // We might need to create this view if it doesn't exist
    }
}
