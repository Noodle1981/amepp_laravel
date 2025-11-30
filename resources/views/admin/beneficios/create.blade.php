@extends('layouts.admin')

@section('title', 'Crear Nuevo Beneficio')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nuevo Beneficio</h1>
        <a href="{{ route('admin.beneficios.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.beneficios.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_vigencia_desde" class="form-label">Vigencia Desde</label>
                        <input type="date" class="form-control @error('fecha_vigencia_desde') is-invalid @enderror" id="fecha_vigencia_desde" name="fecha_vigencia_desde" value="{{ old('fecha_vigencia_desde') }}" required>
                        @error('fecha_vigencia_desde')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_vigencia_hasta" class="form-label">Vigencia Hasta</label>
                        <input type="date" class="form-control @error('fecha_vigencia_hasta') is-invalid @enderror" id="fecha_vigencia_hasta" name="fecha_vigencia_hasta" value="{{ old('fecha_vigencia_hasta') }}">
                        @error('fecha_vigencia_hasta')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="orden" class="form-label">Orden</label>
                        <input type="number" class="form-control @error('orden') is-invalid @enderror" id="orden" name="orden" value="{{ old('orden', 0) }}" min="0" required>
                        @error('orden')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion') }}</textarea>
                        @error('descripcion')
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
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="esta_activo" name="esta_activo" value="1" {{ old('esta_activo', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="esta_activo">
                                ¿Está Activo?
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">Guardar Beneficio</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
