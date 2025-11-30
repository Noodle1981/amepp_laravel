<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Noticia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NoticiaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $noticias = Noticia::orderBy('fecha_publicacion', 'desc')->paginate(10);
        return view('admin.noticias.index', compact('noticias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.noticias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'resumen' => 'required|string',
            'contenido_completo' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048', // Changed validation
            'fecha_publicacion' => 'required|date',
            'categoria_noticia' => 'required|string|max:255',
            'fuente' => 'nullable|string|max:255',
            'enlace_externo' => 'nullable|url',
            'es_destacada' => 'boolean',
            'esta_publicada' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['es_destacada'] = $request->has('es_destacada');
        $validated['esta_publicada'] = $request->has('esta_publicada');

        Noticia::create($validated);

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Noticia $noticia)
    {
        return view('admin.noticias.edit', compact('noticia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Noticia $noticia)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'resumen' => 'required|string',
            'contenido_completo' => 'required|string',
            'flyer_imagen_url' => 'nullable|image|max:2048',
            'fecha_publicacion' => 'required|date',
            'categoria_noticia' => 'required|string|max:255',
            'fuente' => 'nullable|string|max:255',
            'enlace_externo' => 'nullable|url',
            'es_destacada' => 'boolean',
            'esta_publicada' => 'boolean',
        ]);

        if ($request->hasFile('flyer_imagen_url')) {
            $path = $request->file('flyer_imagen_url')->store('flyers', 'public');
            $validated['flyer_imagen_url'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($validated['titulo']);
        $validated['es_destacada'] = $request->has('es_destacada');
        $validated['esta_publicada'] = $request->has('esta_publicada');

        $noticia->update($validated);

        return redirect()->route('admin.noticias.index')->with('success', 'Noticia actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Noticia $noticia)
    {
        $noticia->delete();
        return redirect()->route('admin.noticias.index')->with('success', 'Noticia eliminada exitosamente.');
    }
}
