@extends('layouts.public')

@section('title', 'Noticias - Mutual Amepp')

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
        <h1 class="mb-4 text-center">Noticias</h1>
        <p class="text-center lead mb-5">Mantente informado con las últimas novedades.</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($noticias as $noticia)
                <div class="col">
                    <div class="card h-100 flyer-card shadow-sm">
                        @if($noticia->flyer_imagen_url)
                            <img src="{{ asset($noticia->flyer_imagen_url) }}" class="card-img-top" alt="{{ $noticia->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($noticia->titulo) }}" class="card-img-top" alt="{{ $noticia->titulo }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $noticia->titulo }}</h5>
                            <p class="card-text text-muted small">
                                <i class="bi bi-calendar-event"></i> {{ $noticia->fecha_publicacion->format('d/m/Y') }}
                            </p>
                            <p class="card-text">{{ $noticia->resumen }}</p>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <!-- Link to full article if we had a show page, or modal -->
                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#noticiaModal{{ $noticia->id }}">
                                Leer Más
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="noticiaModal{{ $noticia->id }}" tabindex="-1" aria-labelledby="noticiaModalLabel{{ $noticia->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="noticiaModalLabel{{ $noticia->id }}">{{ $noticia->titulo }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                @if($noticia->flyer_imagen_url)
                                    <img src="{{ asset($noticia->flyer_imagen_url) }}" class="img-fluid mb-3 rounded" alt="{{ $noticia->titulo }}">
                                @endif
                                <p class="text-muted small">
                                    <i class="bi bi-calendar-event"></i> {{ $noticia->fecha_publicacion->format('d/m/Y') }} | 
                                    <strong>Categoría:</strong> {{ $noticia->categoria_noticia }}
                                </p>
                                <div class="noticia-contenido">
                                    {!! nl2br(e($noticia->contenido_completo)) !!}
                                </div>
                                @if($noticia->enlace_externo)
                                    <div class="mt-3">
                                        <a href="{{ $noticia->enlace_externo }}" target="_blank" class="btn btn-outline-primary">Ver Fuente Original</a>
                                    </div>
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
                    <p class="lead">No hay noticias disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $noticias->links() }}
        </div>
    </main>
@endsection
