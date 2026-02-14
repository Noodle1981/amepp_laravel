@extends('layouts.public')

@section('title', 'Nuestros Talleres - Mutual Amepp')

@section('styles')
    <style>
        body {
            /* padding-top: 120px; handled by layout usually */
        }
    </style>
@endsection

@section('content')
    <main class="container mx-auto py-12 px-4 mt-24">
        <h1 class="mb-4 text-4xl font-headings font-bold text-amepp-morado text-center" data-aos="fade-up">Nuestros Talleres</h1>
        <p class="text-center text-xl text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Capacitación y recreación para todos.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($talleres as $taller)
                <div class="flex flex-col h-full bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="150">
                    <div class="relative h-48">
                        @if($taller->flyer_imagen_url)
                            <img src="{{ asset($taller->flyer_imagen_url) }}" class="w-full h-full object-cover" alt="{{ $taller->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($taller->titulo) }}" class="w-full h-full object-cover" alt="{{ $taller->titulo }}">
                        @endif
                    </div>
                    <div class="p-6 flex-grow">
                        <h5 class="text-xl font-bold mb-2 text-amepp-dark">{{ $taller->titulo }}</h5>
                        <p class="text-sm text-gray-500 mb-2 flex items-center">
                            <i class="bi bi-calendar-event mr-2"></i> {{ $taller->fecha_taller->format('d/m/Y H:i') }}
                        </p>
                        <p class="text-gray-700 mb-4">{{ Str::limit($taller->descripcion, 100) }}</p>
                        <div class="text-sm text-gray-600 border-t border-gray-100 pt-4">
                            <p class="mb-1"><strong>Lugar:</strong> {{ $taller->lugar }}</p>
                            @if($taller->costo)
                                <p><strong>Costo:</strong> {{ $taller->moneda }} {{ number_format($taller->costo, 2) }}</p>
                            @else
                                <p><strong>Costo:</strong> <span class="text-green-600 font-bold">Gratuito</span></p>
                            @endif
                        </div>
                    </div>
                    <div class="p-6 pt-0 bg-white border-none">
                        @if($taller->enlace_inscripcion)
                            <a href="{{ $taller->enlace_inscripcion }}" target="_blank" class="block text-center w-full bg-amepp-turquesa hover:bg-amepp-naranja text-white font-bold py-2 px-4 rounded transition duration-300">Inscribirse</a>
                        @else
                            <button class="w-full bg-gray-300 text-gray-500 font-bold py-2 px-4 rounded cursor-not-allowed" disabled>Inscripción no disponible</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center">
                    <p class="text-xl text-gray-600">No hay talleres disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>
@endsection
