<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Viaje;
use App\Models\Servicio;
use App\Models\Taller;
use App\Models\Beneficio;
use App\Models\Noticia;

class AuditController extends Controller
{
    public function index()
    {
        $activities = collect();

        $viajes = Viaje::with('creator')->get()->map(function ($item) {
            return $this->formatActivity($item, 'Viaje');
        });
        $activities = $activities->concat($viajes);

        $servicios = Servicio::with('creator')->get()->map(function ($item) {
            return $this->formatActivity($item, 'Servicio');
        });
        $activities = $activities->concat($servicios);

        $talleres = Taller::with('creator')->get()->map(function ($item) {
            return $this->formatActivity($item, 'Taller');
        });
        $activities = $activities->concat($talleres);

        $beneficios = Beneficio::with('creator')->get()->map(function ($item) {
            return $this->formatActivity($item, 'Beneficio');
        });
        $activities = $activities->concat($beneficios);

        $noticias = Noticia::with('creator')->get()->map(function ($item) {
            return $this->formatActivity($item, 'Noticia');
        });
        $activities = $activities->concat($noticias);

        // Sort by created_at descending
        $activities = $activities->sortByDesc('created_at');

        return view('admin.audit.index', compact('activities'));
    }

    private function formatActivity($item, $type)
    {
        return (object) [
            'created_at' => $item->created_at,
            'user_name' => $item->creator ? $item->creator->name : 'Desconocido (Sistema/Seeder)',
            'user_role' => $item->creator ? $item->creator->role : '-',
            'action' => 'Creó',
            'type' => $type,
            'title' => $item->nombre ?? $item->titulo ?? 'Sin título',
        ];
    }
}
