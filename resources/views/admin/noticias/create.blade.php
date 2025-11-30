@extends('layouts.admin')

@section('title', 'Crear Nueva Noticia')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nueva Noticia</h1>
        <a href="{{ route('admin.noticias.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.noticias.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="resumen" class="form-label">Resumen</label>
                        <textarea class="form-control @error('resumen') is-invalid @enderror" id="resumen" name="resumen" rows="2" required>{{ old('resumen') }}</textarea>
                        @error('resumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="contenido_completo" class="form-label">Contenido Completo</label>
                        <textarea class="form-control @error('contenido_completo') is-invalid @enderror" id="contenido_completo" name="contenido_completo" rows="6" required>{{ old('contenido_completo') }}</textarea>
                        @error('contenido_completo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="categoria_noticia" class="form-label">Categoría</label>
                        <input type="text" class="form-control @error('categoria_noticia') is-invalid @enderror" id="categoria_noticia" name="categoria_noticia" value="{{ old('categoria_noticia') }}" required>
                        @error('categoria_noticia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="fecha_publicacion" class="form-label">Fecha Publicación</label>
                        <input type="date" class="form-control @error('fecha_publicacion') is-invalid @enderror" id="fecha_publicacion" name="fecha_publicacion" value="{{ old('fecha_publicacion') }}" required>
                        @error('fecha_publicacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="fuente" class="form-label">Fuente</label>
                        <input type="text" class="form-control @error('fuente') is-invalid @enderror" id="fuente" name="fuente" value="{{ old('fuente') }}">
                        @error('fuente')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="enlace_externo" class="form-label">Enlace Externo</label>
                        <input type="url" class="form-control @error('enlace_externo') is-invalid @enderror" id="enlace_externo" name="enlace_externo" value="{{ old('enlace_externo') }}">
                        @error('enlace_externo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="flyer_imagen_url" class="form-label">Imagen Flyer</label>
                        <input type="file" class="form-control @error('flyer_imagen_url') is-invalid @enderror" id="flyer_imagen_url" name="flyer_imagen_url">
                        @error('flyer_imagen_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="esta_publicada" name="esta_publicada" value="1" {{ old('esta_publicada', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="esta_publicada">
                                ¿Publicada?
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="es_destacada" name="es_destacada" value="1" {{ old('es_destacada') ? 'checked' : '' }}>
                            <label class="form-check-label" for="es_destacada">
                                ¿Es Destacada?
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">Guardar Noticia</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
