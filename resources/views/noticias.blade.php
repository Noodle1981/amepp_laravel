@extends('layouts.public')

@section('title', 'Noticias - Mutual Amepp')

@section('styles')
    <style>
        body {
            /* padding-top: 120px; handled by layout usually, but keeping if needed or adjusting logic to pt-24 in content */
        }
    </style>
@endsection

@section('content')
    <main class="container-custom section-padding">
        <h1 class="section-title" data-aos="fade-up">Noticias</h1>
        <p class="text-center text-responsive text-gray-600 mb-16 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">Mantente informado con las últimas novedades.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($noticias as $noticia)
                <div class="card-custom flex flex-col h-full" data-aos="fade-up" data-aos-delay="150">
                    <div class="relative h-48">
                        @if($noticia->flyer_imagen_url)
                            <img src="{{ asset($noticia->flyer_imagen_url) }}" class="w-full h-full object-cover" alt="{{ $noticia->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/400x250.png?text={{ urlencode($noticia->titulo) }}" class="w-full h-full object-cover" alt="{{ $noticia->titulo }}">
                        @endif
                    </div>
                    <div class="p-6 flex-grow">
                        <h5 class="text-xl font-bold mb-2 text-amepp-dark">{{ $noticia->titulo }}</h5>
                        <p class="text-sm text-gray-500 mb-4 flex items-center">
                            <i class="bi bi-calendar-event mr-2"></i> {{ $noticia->fecha_publicacion->format('d/m/Y') }}
                        </p>
                        <p class="text-gray-700">{{ $noticia->resumen }}</p>
                    </div>
                    <div class="p-6 pt-0 bg-white border-none">
                        <button type="button" 
                                class="btn-secondary w-full"
                                onclick="openModal('noticiaModal{{ $noticia->id }}')">
                            Leer Más
                        </button>
                    </div>
                </div>

                <!-- Modal -->
                <div id="noticiaModal{{ $noticia->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title-{{ $noticia->id }}" role="dialog" aria-modal="true">
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <!-- Background overlay -->
                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal('noticiaModal{{ $noticia->id }}')"></div>

                        <!-- Modal panel -->
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full lg:max-w-2xl">
                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                        <h3 class="text-2xl leading-6 font-bold text-amepp-morado mb-4" id="modal-title-{{ $noticia->id }}">
                                            {{ $noticia->titulo }}
                                        </h3>
                                        <div class="mt-2">
                                            @if($noticia->flyer_imagen_url)
                                                <img src="{{ asset($noticia->flyer_imagen_url) }}" class="w-full h-64 object-cover rounded-md mb-4" alt="{{ $noticia->titulo }}">
                                            @endif
                                            <p class="text-sm text-gray-500 mb-2">
                                                <i class="bi bi-calendar-event mr-1"></i> {{ $noticia->fecha_publicacion->format('d/m/Y') }} | 
                                                <strong>Categoría:</strong> {{ $noticia->categoria_noticia }}
                                            </p>
                                            <div class="text-gray-700 space-y-2">
                                                {!! nl2br(e($noticia->contenido_completo)) !!}
                                            </div>
                                             @if($noticia->enlace_externo)
                                                <div class="mt-4">
                                                    <a href="{{ $noticia->enlace_externo }}" target="_blank" class="inline-block border border-amepp-turquesa text-amepp-turquesa hover:bg-amepp-turquesa hover:text-white font-bold py-2 px-4 rounded transition duration-300">
                                                        Ver Fuente Original
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeModal('noticiaModal{{ $noticia->id }}')">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center">
                    <p class="text-xl text-gray-600">No hay noticias disponibles en este momento.</p>
                </div>
            @endforelse
        </div>
        
        <div class="flex justify-center mt-8">
            {{ $noticias->links() }}
        </div>
    </main>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
            document.body.classList.add('overflow-hidden'); // Prevent background scrolling
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        
        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                document.querySelectorAll('[id^="noticiaModal"]').forEach(modal => {
                    if (!modal.classList.contains('hidden')) {
                        closeModal(modal.id);
                    }
                });
            }
        });
    </script>
@endsection
