@extends('layouts.public')

@section('title', 'Nuestros Servicios - Mutual Amepp')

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
        <h1 class="mb-4 text-center">Nuestros Servicios</h1>
        <p class="text-center lead mb-5">Conoce los servicios diseñados para apoyarte en cada etapa.</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($servicios as $servicio)
                <div class="col">
                    <div class="card h-100 flyer-card shadow-sm">
                        @if($servicio->flyer_imagen_url)
                            <img src="{{ asset($servicio->flyer_imagen_url) }}" class="card-img-top" alt="{{ $servicio->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($servicio->titulo) }}" class="card-img-top" alt="{{ $servicio->titulo }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $servicio->titulo }}</h5>
                            <p class="card-text">{{ Str::limit($servicio->descripcion, 100) }}</p>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            @if($servicio->enlace_mas_info)
                                <a href="{{ $servicio->enlace_mas_info }}" target="_blank" class="btn btn-primary w-100">Más Información</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="lead">No hay servicios disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
