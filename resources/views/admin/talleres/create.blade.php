@extends('layouts.admin')

@section('title', 'Crear Nuevo Taller')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nuevo Taller</h1>
        <a href="{{ route('admin.talleres.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.talleres.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="lugar" class="form-label">Lugar</label>
                        <input type="text" class="form-control @error('lugar') is-invalid @enderror" id="lugar" name="lugar" value="{{ old('lugar') }}" required>
                        @error('lugar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_taller" class="form-label">Fecha y Hora</label>
                        <input type="datetime-local" class="form-control @error('fecha_taller') is-invalid @enderror" id="fecha_taller" name="fecha_taller" value="{{ old('fecha_taller') }}" required>
                        @error('fecha_taller')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="duracion" class="form-label">Duración</label>
                        <input type="text" class="form-control @error('duracion') is-invalid @enderror" id="duracion" name="duracion" value="{{ old('duracion') }}" placeholder="Ej: 2 horas">
                        @error('duracion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="cupos_disponibles" class="form-label">Cupos Disponibles</label>
                        <input type="number" class="form-control @error('cupos_disponibles') is-invalid @enderror" id="cupos_disponibles" name="cupos_disponibles" value="{{ old('cupos_disponibles') }}" min="0">
                        @error('cupos_disponibles')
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

                    <div class="col-md-4">
                        <label for="costo" class="form-label">Costo</label>
                        <input type="number" step="0.01" class="form-control @error('costo') is-invalid @enderror" id="costo" name="costo" value="{{ old('costo') }}" min="0">
                        @error('costo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="moneda" class="form-label">Moneda</label>
                        <select class="form-select @error('moneda') is-invalid @enderror" id="moneda" name="moneda" required>
                            <option value="ARS" {{ old('moneda') == 'ARS' ? 'selected' : '' }}>ARS (Pesos Argentinos)</option>
                            <option value="USD" {{ old('moneda') == 'USD' ? 'selected' : '' }}>USD (Dólares)</option>
                        </select>
                        @error('moneda')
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
                        <label for="enlace_inscripcion" class="form-label">Enlace Inscripción</label>
                        <input type="url" class="form-control @error('enlace_inscripcion') is-invalid @enderror" id="enlace_inscripcion" name="enlace_inscripcion" value="{{ old('enlace_inscripcion') }}">
                        @error('enlace_inscripcion')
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
                        <button type="submit" class="btn btn-primary">Guardar Taller</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
