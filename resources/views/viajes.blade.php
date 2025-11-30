@extends('layouts.public')

@section('title', 'Nuestros Viajes - Mutual Amepp')

@section('styles')
    <style>
        body {
            padding-top: 120px;
        }

        .flyer-card img {
            aspect-ratio: 16/9;
            object-fit: cover;
        }

        .breadcrumb-item a {
            text-decoration: none;
        }
    </style>
@endsection

@section('content')
    <main class="container py-5">
        <h1 class="mb-4 text-center">Nuestros Viajes</h1>
        <p class="text-center lead mb-5">Explora el mundo con nosotros.</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($viajes as $viaje)
                <div class="col">
                    <div class="card h-100 flyer-card shadow-sm">
                        @if($viaje->flyer_imagen_url)
                            <img src="{{ asset($viaje->flyer_imagen_url) }}" class="card-img-top" alt="{{ $viaje->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($viaje->titulo) }}" class="card-img-top" alt="{{ $viaje->titulo }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $viaje->titulo }}</h5>
                            <p class="card-text text-muted small">
                                <i class="bi bi-calendar-event"></i> Salida: {{ $viaje->fecha_salida->format('d/m/Y') }}
                            </p>
                            <p class="card-text">{{ Str::limit($viaje->descripcion, 100) }}</p>
                            <p class="card-text">
                                <strong>Destino:</strong> {{ $viaje->destino }}<br>
                                @if($viaje->precio)
                                    <strong>Precio:</strong> {{ $viaje->moneda }} {{ number_format($viaje->precio, 2) }}
                                @endif
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            @if($viaje->enlace_mas_info)
                                <a href="{{ $viaje->enlace_mas_info }}" target="_blank" class="btn btn-primary w-100">Más Información</a>
                            @else
                                <button class="btn btn-secondary w-100" disabled>Más Info no disponible</button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="lead">No hay viajes disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
