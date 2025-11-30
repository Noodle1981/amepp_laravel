<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $servicios = Servicio::orderBy('orden')->paginate(10);
        return view('admin.servicios.index', compact('servicios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.servicios.create');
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
            'fecha_publicacion' => 'required|date',
            'enlace_mas_info' => 'nullable|url',
            'orden' => 'required|integer|min:0',
            'esta_activo' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['esta_activo'] = $request->has('esta_activo');

        Servicio::create($validated);

        return redirect()->route('admin.servicios.index')->with('success', 'Servicio creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Servicio $servicio)
    {
        return view('admin.servicios.edit', compact('servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Servicio $servicio)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048',
            'fecha_publicacion' => 'required|date',
            'enlace_mas_info' => 'nullable|url',
            'orden' => 'required|integer|min:0',
            'esta_activo' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['esta_activo'] = $request->has('esta_activo');

        $servicio->update($validated);

        return redirect()->route('admin.servicios.index')->with('success', 'Servicio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return redirect()->route('admin.servicios.index')->with('success', 'Servicio eliminado exitosamente.');
    }
}
