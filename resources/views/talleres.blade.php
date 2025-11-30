@extends('layouts.public')

@section('title', 'Nuestros Talleres - Mutual Amepp')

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
        <h1 class="mb-4 text-center">Nuestros Talleres</h1>
        <p class="text-center lead mb-5">Capacitación y recreación para todos.</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($talleres as $taller)
                <div class="col">
                    <div class="card h-100 flyer-card shadow-sm">
                        @if($taller->flyer_imagen_url)
                            <img src="{{ asset($taller->flyer_imagen_url) }}" class="card-img-top" alt="{{ $taller->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($taller->titulo) }}" class="card-img-top" alt="{{ $taller->titulo }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $taller->titulo }}</h5>
                            <p class="card-text text-muted small">
                                <i class="bi bi-calendar-event"></i> {{ $taller->fecha_taller->format('d/m/Y H:i') }}
                            </p>
                            <p class="card-text">{{ Str::limit($taller->descripcion, 100) }}</p>
                            <p class="card-text">
                                <strong>Lugar:</strong> {{ $taller->lugar }}<br>
                                @if($taller->costo)
                                    <strong>Costo:</strong> {{ $taller->moneda }} {{ number_format($taller->costo, 2) }}
                                @else
                                    <strong>Costo:</strong> Gratuito
                                @endif
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            @if($taller->enlace_inscripcion)
                                <a href="{{ $taller->enlace_inscripcion }}" target="_blank" class="btn btn-primary w-100">Inscribirse</a>
                            @else
                                <button class="btn btn-secondary w-100" disabled>Inscripción no disponible</button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="lead">No hay talleres disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
