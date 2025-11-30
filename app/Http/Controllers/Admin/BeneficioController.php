<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeneficioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beneficios = Beneficio::orderBy('orden')->paginate(10);
        return view('admin.beneficios.index', compact('beneficios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.beneficios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048',
            'fecha_vigencia_desde' => 'required|date',
            'fecha_vigencia_hasta' => 'nullable|date|after_or_equal:fecha_vigencia_desde',
            'orden' => 'required|integer|min:0',
            'esta_activo' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['esta_activo'] = $request->has('esta_activo');

        Beneficio::create($validated);

        return redirect()->route('admin.beneficios.index')->with('success', 'Beneficio creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Beneficio $beneficio)
    {
        return view('admin.beneficios.edit', compact('beneficio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beneficio $beneficio)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048',
            'fecha_vigencia_desde' => 'required|date',
            'fecha_vigencia_hasta' => 'nullable|date|after_or_equal:fecha_vigencia_desde',
            'orden' => 'required|integer|min:0',
            'esta_activo' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['esta_activo'] = $request->has('esta_activo');

        $beneficio->update($validated);

        return redirect()->route('admin.beneficios.index')->with('success', 'Beneficio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Beneficio $beneficio)
    {
        $beneficio->delete();
        return redirect()->route('admin.beneficios.index')->with('success', 'Beneficio eliminado exitosamente.');
    }
}
