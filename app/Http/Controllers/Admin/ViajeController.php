<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Viaje;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ViajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viajes = Viaje::latest()->paginate(10);
        return view('admin.viajes.index', compact('viajes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.viajes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048', // Changed validation
            'fecha_inicio_viaje' => 'required|date',
            'fecha_fin_viaje' => 'nullable|date|after_or_equal:fecha_inicio_viaje', // Made nullable
            'duracion_dias' => 'nullable|integer|min:1', // Made nullable
            'precio' => 'nullable|numeric|min:0', // Made nullable
            'moneda' => 'required|string|max:3',
            'destino_principal' => 'required|string|max:255',
            'capacidad_maxima' => 'nullable|integer|min:1', // Made nullable
            'estado' => 'required|in:programado,confirmado,realizado,cancelado',
            'itinerario' => 'nullable|string',
            'incluye' => 'nullable|string',
            'no_incluye' => 'nullable|string',
            'requisitos_viaje' => 'nullable|string',
            'notas_adicionales' => 'nullable|string',
            'es_destacado' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['nombre']);

        Viaje::create($validated);

        return redirect()->route('admin.viajes.index')->with('success', 'Viaje creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Viaje $viaje)
    {
        return view('admin.viajes.edit', compact('viaje'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Viaje $viaje)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048',
            'fecha_inicio_viaje' => 'required|date',
            'fecha_fin_viaje' => 'nullable|date|after_or_equal:fecha_inicio_viaje',
            'duracion_dias' => 'nullable|integer|min:1',
            'precio' => 'nullable|numeric|min:0',
            'moneda' => 'required|string|max:3',
            'destino_principal' => 'required|string|max:255',
            'capacidad_maxima' => 'nullable|integer|min:1',
            'estado' => 'required|in:programado,confirmado,realizado,cancelado',
            'itinerario' => 'nullable|string',
            'incluye' => 'nullable|string',
            'no_incluye' => 'nullable|string',
            'requisitos_viaje' => 'nullable|string',
            'notas_adicionales' => 'nullable|string',
            'es_destacado' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['nombre']);
        // Handle boolean checkbox not sending '0' if unchecked
        $validated['es_destacado'] = $request->has('es_destacado');

        $viaje->update($validated);

        return redirect()->route('admin.viajes.index')->with('success', 'Viaje actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Viaje $viaje)
    {
        $viaje->delete();
        return redirect()->route('admin.viajes.index')->with('success', 'Viaje eliminado exitosamente.');
    }
}
