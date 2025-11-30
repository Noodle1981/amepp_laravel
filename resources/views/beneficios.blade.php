@extends('layouts.public')

@section('title', 'Nuestros Beneficios - Mutual Amepp')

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

        <h1 class="mb-4 text-center">Nuestros Beneficios</h1>
        <p class="text-center lead mb-5">Descubre los convenios y ventajas exclusivas para nuestros miembros.</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($beneficios as $beneficio)
                <div class="col">
                    <div class="card h-100 flyer-card shadow-sm">
                        @if($beneficio->flyer_imagen_url)
                            <img src="{{ asset($beneficio->flyer_imagen_url) }}" class="card-img-top" alt="{{ $beneficio->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($beneficio->titulo) }}" class="card-img-top" alt="{{ $beneficio->titulo }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $beneficio->titulo }}</h5>
                            <p class="card-text">{{ Str::limit($beneficio->descripcion, 100) }}</p>
                            @if($beneficio->fecha_vigencia_hasta)
                                <p class="card-text text-muted small">
                                    Vigente hasta: {{ $beneficio->fecha_vigencia_hasta->format('d/m/Y') }}
                                </p>
                            @endif
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#beneficioModal{{ $beneficio->id }}">
                                Ver Detalles
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="beneficioModal{{ $beneficio->id }}" tabindex="-1" aria-labelledby="beneficioModalLabel{{ $beneficio->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="beneficioModalLabel{{ $beneficio->id }}">{{ $beneficio->titulo }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>{{ $beneficio->descripcion }}</p>
                                @if($beneficio->fecha_vigencia_desde)
                                    <p><strong>Vigente desde:</strong> {{ $beneficio->fecha_vigencia_desde->format('d/m/Y') }}</p>
                                @endif
                                @if($beneficio->fecha_vigencia_hasta)
                                    <p><strong>Vigente hasta:</strong> {{ $beneficio->fecha_vigencia_hasta->format('d/m/Y') }}</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="lead">No hay beneficios disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
