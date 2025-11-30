@extends('layouts.admin')

@section('title', 'Editar Viaje')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Viaje: {{ $viaje->nombre }}</h1>
        <a href="{{ route('admin.viajes.index') }}" class="btn btn-secondary">
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion', $viaje->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_inicio_viaje" class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control @error('fecha_inicio_viaje') is-invalid @enderror" id="fecha_inicio_viaje" name="fecha_inicio_viaje" value="{{ old('fecha_inicio_viaje', $viaje->fecha_inicio_viaje->format('Y-m-d')) }}" required>
                        @error('fecha_inicio_viaje')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_fin_viaje" class="form-label">Fecha Fin</label>
                        <input type="date" class="form-control @error('fecha_fin_viaje') is-invalid @enderror" id="fecha_fin_viaje" name="fecha_fin_viaje" value="{{ old('fecha_fin_viaje', $viaje->fecha_fin_viaje->format('Y-m-d')) }}" required>
                        @error('fecha_fin_viaje')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="duracion_dias" class="form-label">Duración (días)</label>
                        <input type="number" class="form-control @error('duracion_dias') is-invalid @enderror" id="duracion_dias" name="duracion_dias" value="{{ old('duracion_dias', $viaje->duracion_dias) }}" min="1" required>
                        @error('duracion_dias')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="capacidad_maxima" class="form-label">Capacidad Máxima</label>
                        <input type="number" class="form-control @error('capacidad_maxima') is-invalid @enderror" id="capacidad_maxima" name="capacidad_maxima" value="{{ old('capacidad_maxima', $viaje->capacidad_maxima) }}" min="1" required>
                        @error('capacidad_maxima')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror" id="precio" name="precio" value="{{ old('precio', $viaje->precio) }}" min="0" required>
                        @error('precio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="moneda" class="form-label">Moneda</label>
                        <select class="form-select @error('moneda') is-invalid @enderror" id="moneda" name="moneda" required>
                            <option value="ARS" {{ old('moneda', $viaje->moneda) == 'ARS' ? 'selected' : '' }}>ARS (Pesos Argentinos)</option>
                            <option value="USD" {{ old('moneda', $viaje->moneda) == 'USD' ? 'selected' : '' }}>USD (Dólares)</option>
                        </select>
                        @error('moneda')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                            <option value="programado" {{ old('estado', $viaje->estado) == 'programado' ? 'selected' : '' }}>Programado</option>
                            <option value="confirmado" {{ old('estado', $viaje->estado) == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                            <option value="realizado" {{ old('estado', $viaje->estado) == 'realizado' ? 'selected' : '' }}>Realizado</option>
                            <option value="cancelado" {{ old('estado', $viaje->estado) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="flyer_imagen_url" class="form-label">URL Imagen Flyer</label>
                        <input type="url" class="form-control @error('flyer_imagen_url') is-invalid @enderror" id="flyer_imagen_url" name="flyer_imagen_url" value="{{ old('flyer_imagen_url', $viaje->flyer_imagen_url) }}">
                        @error('flyer_imagen_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="itinerario" class="form-label">Itinerario</label>
                        <textarea class="form-control @error('itinerario') is-invalid @enderror" id="itinerario" name="itinerario" rows="3">{{ old('itinerario', $viaje->itinerario) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="incluye" class="form-label">Incluye</label>
                        <textarea class="form-control @error('incluye') is-invalid @enderror" id="incluye" name="incluye" rows="3">{{ old('incluye', $viaje->incluye) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="no_incluye" class="form-label">No Incluye</label>
                        <textarea class="form-control @error('no_incluye') is-invalid @enderror" id="no_incluye" name="no_incluye" rows="3">{{ old('no_incluye', $viaje->no_incluye) }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="es_destacado" name="es_destacado" value="1" {{ old('es_destacado', $viaje->es_destacado) ? 'checked' : '' }}>
                            <label class="form-check-label" for="es_destacado">
                                ¿Es Destacado?
                            </label>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">Actualizar Viaje</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
