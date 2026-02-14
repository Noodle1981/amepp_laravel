@extends('layouts.public')

@section('title', 'Nuestros Servicios - Mutual Amepp')

@section('styles')
    <style>
        body {
            /* padding-top: 120px; */
        }
    </style>
@endsection

@section('content')
    <main class="container mx-auto py-12 px-4 mt-24">
        <h1 class="mb-4 text-4xl font-headings font-bold text-amepp-morado text-center" data-aos="fade-up">Nuestros Servicios</h1>
        <p class="text-center text-xl text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Conoce los servicios diseñados para apoyarte en cada etapa.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($servicios as $servicio)
                <div class="flex flex-col h-full bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="150">
                    <div class="relative h-48">
                        @if($servicio->flyer_imagen_url)
                            <img src="{{ asset($servicio->flyer_imagen_url) }}" class="w-full h-full object-cover" alt="{{ $servicio->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($servicio->titulo) }}" class="w-full h-full object-cover" alt="{{ $servicio->titulo }}">
                        @endif
                    </div>
                    <div class="p-6 flex-grow">
                        <h5 class="text-xl font-bold mb-2 text-amepp-dark">{{ $servicio->titulo }}</h5>
                        <p class="text-gray-700">{{ Str::limit($servicio->descripcion, 100) }}</p>
                    </div>
                    <div class="p-6 pt-0 bg-white border-none">
                        @if($servicio->enlace_mas_info)
                            <a href="{{ $servicio->enlace_mas_info }}" target="_blank" class="block text-center w-full bg-amepp-naranja hover:bg-amepp-rosadofluo text-white font-bold py-2 px-4 rounded transition duration-300">Más Información</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center">
                    <p class="text-xl text-gray-600">No hay servicios disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
