@extends('layouts.public')

@section('title', 'Nuestros Beneficios - Mutual Amepp')

@section('styles')
    <style>
        body {
             /* padding-top: 120px; handled by layout usually */
        }
    </style>
@endsection

@section('content')
    <main class="container-custom section-padding">

        <h1 class="section-title" data-aos="fade-up">Nuestros Beneficios</h1>
        <p class="text-center text-responsive text-gray-600 mb-16 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">Descubre los convenios y ventajas exclusivas para nuestros miembros.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($beneficios as $beneficio)
                <div class="card-custom flex flex-col h-full" data-aos="fade-up" data-aos-delay="150">
                    <div class="relative h-48">
                        @if($beneficio->flyer_imagen_url)
                            <img src="{{ asset($beneficio->flyer_imagen_url) }}" class="w-full h-full object-cover" alt="{{ $beneficio->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($beneficio->titulo) }}" class="w-full h-full object-cover" alt="{{ $beneficio->titulo }}">
                        @endif
                    </div>
                    <div class="p-6 flex-grow">
                        <h5 class="text-xl font-bold mb-2 text-amepp-dark">{{ $beneficio->titulo }}</h5>
                        <p class="text-gray-700 mb-4">{{ Str::limit($beneficio->descripcion, 100) }}</p>
                        @if($beneficio->fecha_vigencia_hasta)
                            <p class="text-sm text-gray-500">
                                Vigente hasta: {{ $beneficio->fecha_vigencia_hasta->format('d/m/Y') }}
                            </p>
                        @endif
                    </div>
                    <div class="p-6 pt-0 bg-white border-none">
                        <button type="button" 
                                class="btn-secondary w-full"
                                onclick="openModal('beneficioModal{{ $beneficio->id }}')">
                            Ver Detalles
                        </button>
                    </div>
                </div>

                <!-- Modal -->
                <div id="beneficioModal{{ $beneficio->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title-{{ $beneficio->id }}" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal('beneficioModal{{ $beneficio->id }}')"></div> <!-- Overlay -->

                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                        <h3 class="text-lg leading-6 font-medium text-amepp-morado mb-2" id="modal-title-{{ $beneficio->id }}">
                                            {{ $beneficio->titulo }}
                                        </h3>
                                        <div class="mt-2 text-gray-600">
                                            <p>{{ $beneficio->descripcion }}</p>
                                            @if($beneficio->fecha_vigencia_desde)
                                                <p class="mt-2"><strong>Vigente desde:</strong> {{ $beneficio->fecha_vigencia_desde->format('d/m/Y') }}</p>
                                            @endif
                                            @if($beneficio->fecha_vigencia_hasta)
                                                <p><strong>Vigente hasta:</strong> {{ $beneficio->fecha_vigencia_hasta->format('d/m/Y') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeModal('beneficioModal{{ $beneficio->id }}')">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center">
                    <p class="text-xl text-gray-600">No hay beneficios disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
    </main>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    </script>
@endsection
