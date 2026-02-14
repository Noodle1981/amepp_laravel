@extends('layouts.public')

@section('title', 'Nuestros Viajes - Mutual Amepp')

@section('styles')
    <style>
        body {
            /* padding-top: 120px; handled by layout usually */
        }
    </style>
@endsection

@section('content')
    <main class="container mx-auto py-12 px-4 mt-24">
        <h1 class="mb-4 text-4xl font-headings font-bold text-amepp-morado text-center" data-aos="fade-up">Nuestros Viajes</h1>
        <p class="text-center text-xl text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Explora el mundo con nosotros.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($viajes as $viaje)
                <div class="flex flex-col h-full bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="150" id="viaje-id-{{ $viaje->id }}"> <!-- Added anchor ID based on index logic, though logic uses dynamic data here -->
                    <div class="relative h-48">
                         <a href="{{ $viaje->enlace_mas_info ?? '#' }}" target="_blank" class="block w-full h-full"> 
                            @if($viaje->flyer_imagen_url)
                                <img src="{{ asset($viaje->flyer_imagen_url) }}" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" alt="{{ $viaje->titulo }}">
                            @else
                                <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($viaje->titulo) }}" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" alt="{{ $viaje->titulo }}">
                            @endif
                         </a>
                    </div>
                    <div class="p-6 flex-grow">
                        <h5 class="text-xl font-bold mb-2 text-amepp-dark">
                            <a href="{{ $viaje->enlace_mas_info ?? '#' }}" class="hover:text-amepp-turquesa transition duration-300">{{ $viaje->titulo }}</a>
                        </h5>
                        <p class="text-sm text-gray-500 mb-2 flex items-center">
                            <i class="bi bi-calendar-event mr-2"></i> Salida: {{ $viaje->fecha_salida->format('d/m/Y') }}
                        </p>
                        <p class="text-gray-700 mb-4">{{ Str::limit($viaje->descripcion, 100) }}</p>
                        <div class="text-sm text-gray-600 border-t border-gray-100 pt-4">
                            <p class="mb-1"><strong>Destino:</strong> {{ $viaje->destino }}</p>
                            @if($viaje->precio)
                                <p class="text-amepp-rosadofluo font-bold text-lg">
                                    {{ $viaje->moneda }} {{ number_format($viaje->precio, 2) }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="p-6 pt-0 bg-white border-none">
                        @if($viaje->enlace_mas_info)
                            <a href="{{ $viaje->enlace_mas_info }}" target="_blank" class="block text-center w-full bg-amepp-naranja hover:bg-amepp-rosadofluo text-white font-bold py-2 px-4 rounded transition duration-300">Más Información</a>
                        @else
                            <button class="w-full bg-gray-300 text-gray-500 font-bold py-2 px-4 rounded cursor-not-allowed" disabled>Más Info no disponible</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center">
                    <p class="text-xl text-gray-600">No hay viajes disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
