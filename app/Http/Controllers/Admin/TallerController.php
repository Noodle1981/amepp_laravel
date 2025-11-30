<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TallerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $talleres = Taller::orderBy('fecha_taller', 'desc')->paginate(10);
        return view('admin.talleres.index', compact('talleres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.talleres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048', // Changed validation
            'fecha_taller' => 'required|date',
            'duracion' => 'nullable|string|max:255', // Made nullable
            'lugar' => 'required|string|max:255',
            'costo' => 'nullable|numeric|min:0', // Made nullable
            'moneda' => 'required|string|max:3',
            'cupos_disponibles' => 'nullable|integer|min:0', // Made nullable
            'enlace_inscripcion' => 'nullable|url',
            'orden' => 'required|integer|min:0',
            'esta_activo' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['esta_activo'] = $request->has('esta_activo');

        Taller::create($validated);

        return redirect()->route('admin.talleres.index')->with('success', 'Taller creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Taller $taller)
    {
        return view('admin.talleres.edit', compact('taller'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Taller $taller)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048',
            'fecha_taller' => 'required|date',
            'duracion' => 'nullable|string|max:255',
            'lugar' => 'required|string|max:255',
            'costo' => 'nullable|numeric|min:0',
            'moneda' => 'required|string|max:3',
            'cupos_disponibles' => 'nullable|integer|min:0',
            'enlace_inscripcion' => 'nullable|url',
            'orden' => 'required|integer|min:0',
            'esta_activo' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['esta_activo'] = $request->has('esta_activo');

        $taller->update($validated);

        return redirect()->route('admin.talleres.index')->with('success', 'Taller actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Taller $taller)
    {
        $taller->delete();
        return redirect()->route('admin.talleres.index')->with('success', 'Taller eliminado exitosamente.');
    }
}
