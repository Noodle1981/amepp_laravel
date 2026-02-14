@extends('layouts.public')

@section('title', 'AMEPP - Mutual de Empleados Públicos')

@section('content')
    <!-- Sección Principal (Hero) -->
    <section id="principal" class="min-h-screen flex items-center justify-center text-center relative bg-fixed bg-center bg-cover" style="background-image: linear-gradient(45deg, rgba(138, 16, 102, 0.85), rgba(11, 169, 228, 0.75)), url('{{ asset('img/comision.jpg') }}');">
        <div class="max-w-5xl mx-auto px-6 py-12 bg-black/20 backdrop-blur-sm rounded-3xl shadow-2xl">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 text-shadow-lg" data-aos="fade-up">Bienvenidos a AMEPP</h1>
            <p class="text-xl md:text-3xl text-white/95 mb-10 font-light leading-relaxed" data-aos="fade-up" data-aos-delay="200">Tu mutual de confianza, comprometida con el bienestar de los empleados públicos.</p>
            <a href="#beneficios" class="inline-block px-10 py-5 bg-white text-amepp-naranja font-bold text-lg rounded-full shadow-2xl hover:bg-amepp-naranja hover:text-white transform hover:-translate-y-2 hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="400">Descubre los Beneficios</a>
        </div>
    </section>

    <!-- Sección Quiénes Somos -->
    <section id="quienes-somos" class="section-padding bg-amepp-light">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <h2 class="section-title text-left after:mx-0">Quiénes Somos</h2>
                    <p class="text-responsive leading-relaxed text-gray-700 mb-6">AMEPP es una asociación mutual que nuclea a los empleados públicos de la provincia, brindando servicios y beneficios pensados para mejorar su calidad de vida y la de sus familias.</p>
                    <p class="text-gray-600 mb-8 text-lg">Con más de <span class="font-bold text-3xl text-amepp-turquesa counter" data-target="20">0</span> años de trayectoria, nos hemos consolidado como un referente en el sector, trabajando día a día con compromiso y transparencia.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <h4 class="text-xl font-bold mb-2 flex items-center"><i class="bi bi-bullseye text-amepp-turquesa mr-2"></i>Misión</h4>
                            <p class="text-gray-600">Brindar soluciones integrales y accesibles a nuestros asociados.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 flex items-center"><i class="bi bi-eye text-amepp-turquesa mr-2"></i>Visión</h4>
                            <p class="text-gray-600">Ser la mutual líder reconocida por su excelencia y cercanía con el empleado público.</p>
                        </div>
                    </div>
                </div>
                <div class="text-center" data-aos="fade-left" data-aos-delay="200">
                    <img src="{{ asset('img/quienes-somos-img.jpg') }}" class="w-full max-h-[450px] object-cover rounded-2xl shadow-2xl" alt="Equipo AMEPP o Imagen Representativa">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center mt-16 pt-8">
                <div class="p-6 transition duration-300 hover:scale-105" data-aos="zoom-in">
                    <i class="bi bi-people-fill text-6xl text-amepp-turquesa mb-4 inline-block"></i>
                    <h3 class="text-4xl font-bold mb-2"><span class="counter" data-target="5000">0</span>+</h3>
                    <p class="text-gray-500 font-semibold">Socios Activos</p>
                </div>
                <div class="p-6 transition duration-300 hover:scale-105" data-aos="zoom-in" data-aos-delay="100">
                    <i class="bi bi-patch-check-fill text-6xl text-amepp-naranja mb-4 inline-block"></i>
                    <h3 class="text-4xl font-bold mb-2"><span class="counter" data-target="150">0</span>+</h3>
                    <p class="text-gray-500 font-semibold">Convenios y Acuerdos</p>
                </div>
                <div class="p-6 transition duration-300 hover:scale-105" data-aos="zoom-in" data-aos-delay="200">
                    <i class="bi bi-calendar-check-fill text-6xl text-amepp-verdepasto mb-4 inline-block"></i>
                    <h3 class="text-4xl font-bold mb-2"><span class="counter" data-target="20">0</span>+</h3>
                    <p class="text-gray-500 font-semibold">Años de Experiencia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Institucional (Carrusel simplificado con CSS snap) -->
    <section id="institucional" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-headings font-bold text-amepp-morado mb-4 text-center relative pb-2 after:content-[''] after:block after:w-16 after:h-1 after:bg-gradient-to-r after:from-amepp-naranja after:to-amepp-rosadofluo after:mx-auto after:mt-2" data-aos="fade-up">Nuestra Institución en Imágenes</h2>
            <p class="text-center text-xl text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Un vistazo a nuestros momentos y espacios.</p>

            <!-- Carrusel CSS Snap -->
            <div class="relative w-full overflow-hidden rounded-2xl shadow-2xl" data-aos="zoom-in-up" data-aos-delay="200">
                <div class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide">
                    <!-- Slide 1 -->
                    <div class="min-w-full snap-center relative">
                        <img src="{{ asset('img/institucional1.jpg') }}" class="w-full h-[550px] object-cover" alt="Espacios Modernos">
                        <div class="absolute bottom-0 left-0 w-full bg-black/50 p-6 text-white text-center">
                            <h5 class="text-2xl font-bold">Espacios Modernos</h5>
                            <p>Instalaciones pensadas para tu comodidad.</p>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="min-w-full snap-center relative">
                        <img src="{{ asset('img/institucional2.jpg') }}" class="w-full h-[550px] object-cover" alt="Eventos y Comunidad">
                        <div class="absolute bottom-0 left-0 w-full bg-black/50 p-6 text-white text-center">
                            <h5 class="text-2xl font-bold">Eventos y Comunidad</h5>
                            <p>Fomentando la unión entre nuestros asociados.</p>
                        </div>
                    </div>
                    <!-- Slide 3 -->
                    <div class="min-w-full snap-center relative">
                        <img src="{{ asset('img/institucional3.jpg') }}" class="w-full h-[550px] object-cover" alt="Compromiso Diario">
                        <div class="absolute bottom-0 left-0 w-full bg-black/50 p-6 text-white text-center">
                            <h5 class="text-2xl font-bold">Compromiso Diario</h5>
                            <p>Trabajando por y para los empleados públicos.</p>
                        </div>
                    </div>
                </div>
                <div class="absolute inset-0 flex items-center justify-between px-4 pointer-events-none">
                    <span class="text-white text-opacity-50 text-sm bg-black/30 px-2 rounded">Desliza para ver más &rarr;</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Beneficios -->
    <section id="beneficios" class="section-padding bg-amepp-light">
        <div class="container-custom">
            <h2 class="section-title" data-aos="fade-up">Nuestros Beneficios</h2>
            <p class="text-center text-responsive text-gray-600 mb-16 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">Descubre todo lo que AMEPP tiene para ofrecerte.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Beneficio 1 -->
                <div class="group h-full" data-aos="fade-up" data-aos-delay="150">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full relative border-t-4 border-amepp-naranja transition duration-300 hover:-translate-y-2 hover:shadow-xl p-8 text-center">
                        <div class="w-20 h-20 mx-auto bg-amepp-naranja text-white rounded-full flex items-center justify-center mb-6 shadow-md text-3xl">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="text-xl font-bold text-amepp-morado mb-3">Asesoramiento Legal</h5>
                        <p class="text-gray-600">Acceso a consultas legales gratuitas o con aranceles preferenciales para proteger tus derechos.</p>
                    </div>
                </div>
                <!-- Beneficio 2 -->
                <div class="group h-full" data-aos="fade-up" data-aos-delay="250">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full relative border-t-4 border-amepp-rosadofluo transition duration-300 hover:-translate-y-2 hover:shadow-xl p-8 text-center">
                        <div class="w-20 h-20 mx-auto bg-amepp-rosadofluo text-white rounded-full flex items-center justify-center mb-6 shadow-md text-3xl">
                            <i class="bi bi-heart-pulse"></i>
                        </div>
                        <h5 class="text-xl font-bold text-amepp-morado mb-3">Cobertura de Salud</h5>
                        <p class="text-gray-600">Convenios con prestadores médicos y descuentos en farmacias para cuidar tu bienestar.</p>
                    </div>
                </div>
                <!-- Beneficio 3 -->
                <div class="group h-full" data-aos="fade-up" data-aos-delay="350">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full relative border-t-4 border-amepp-verdepasto transition duration-300 hover:-translate-y-2 hover:shadow-xl p-8 text-center">
                        <div class="w-20 h-20 mx-auto bg-amepp-verdepasto text-white rounded-full flex items-center justify-center mb-6 shadow-md text-3xl">
                            <i class="bi bi-piggy-bank"></i>
                        </div>
                        <h5 class="text-xl font-bold text-amepp-morado mb-3">Ayuda Económica</h5>
                        <p class="text-gray-600">Líneas de crédito y subsidios accesibles para tus proyectos y necesidades.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Servicios -->
    <section id="servicios" class="section-padding bg-amepp-gray">
        <div class="container-custom">
            <h2 class="section-title" data-aos="fade-up">Nuestras Propuestas</h2>
            <p class="text-center text-responsive text-gray-600 mb-16 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">Explora los talleres, servicios y beneficios que tenemos para ti.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Talleres -->
                <div class="h-full" data-aos="zoom-in-up">
                    <a href="{{ url('/talleres') }}" class="block h-full group">
                        <div class="card-custom p-8 flex items-center h-full">
                            <i class="bi bi-easel-fill text-6xl text-amepp-turquesa mr-6 group-hover:scale-110 transition-transform duration-300"></i>
                            <div>
                                <h5 class="text-xl font-bold text-amepp-morado mb-2">Talleres</h5>
                                <p class="text-gray-600">Descubre nuestra oferta de talleres formativos y recreativos.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Servicios -->
                <div class="h-full" data-aos="zoom-in-up" data-aos-delay="100">
                    <a href="{{ url('/servicios') }}" class="block h-full group">
                        <div class="card-custom p-8 flex items-center h-full">
                            <i class="bi bi-gear-wide-connected text-6xl text-amepp-lilaclaro mr-6 group-hover:scale-110 transition-transform duration-300"></i>
                            <div>
                                <h5 class="text-xl font-bold text-amepp-morado mb-2">Servicios</h5>
                                <p class="text-gray-600">Conoce los diferentes servicios que ofrecemos para apoyarte.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Beneficios Link -->
                <div class="h-full" data-aos="zoom-in-up" data-aos-delay="200">
                    <a href="{{ url('/beneficios') }}" class="block h-full group">
                        <div class="card-custom p-8 flex items-center h-full">
                            <i class="bi bi-card-checklist text-6xl text-amepp-morado mr-6 group-hover:scale-110 transition-transform duration-300"></i>
                            <div>
                                <h5 class="text-xl font-bold text-amepp-morado mb-2">Beneficios</h5>
                                <p class="text-gray-600">Accede a convenios y beneficios exclusivos para miembros.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Turismo -->
    <section id="turismo" class="section-padding bg-white">
        <div class="container-custom">
            <h2 class="section-title" data-aos="fade-up">Destinos y Experiencias con ROCIO TOUR</h2>
            <p class="text-center text-responsive text-gray-600 mb-16 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">Descubre las últimas propuestas de viaje que ROCIO TOUR tiene para vos. ¡Prepara tus maletas!</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- Viaje 1 -->
                <div class="h-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full hover:-translate-y-2 hover:shadow-xl transition duration-300 flex flex-col">
                        <a href="{{ url('/viajes') }}#viaje-id-1" class="block overflow-hidden h-56">
                            <img src="https://via.placeholder.com/400x250.png?text=Flyer+Viaje+Patagonia" class="w-full h-full object-cover transition duration-300 hover:scale-105 hover:brightness-90" alt="Viaje a la Patagonia">
                        </a>
                        <div class="p-6 flex-grow">
                            <h5 class="text-xl font-bold mb-3"><a href="{{ url('/viajes') }}#viaje-id-1" class="text-amepp-dark hover:text-amepp-turquesa transition duration-300 no-underline">Aventura en la Patagonia</a></h5>
                            <p class="text-gray-600">Explora glaciares, montañas y lagos en un viaje inolvidable. Salida grupal confirmada.</p>
                        </div>
                        <div class="p-6 pt-0 border-t border-gray-100 mt-auto">
                            <small class="text-gray-500 block mb-1">Publicado: 28 de Julio, 2024</small>
                            <small class="text-green-600 font-bold">Fecha del viaje: 15 de Septiembre, 2024</small>
                        </div>
                    </div>
                </div>

                <!-- Viaje 2 -->
                <div class="h-full" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full hover:-translate-y-2 hover:shadow-xl transition duration-300 flex flex-col">
                        <a href="{{ url('/viajes') }}#viaje-id-2" class="block overflow-hidden h-56">
                            <img src="https://via.placeholder.com/400x250.png?text=Flyer+Viaje+Norte" class="w-full h-full object-cover transition duration-300 hover:scale-105 hover:brightness-90" alt="Viaje al Norte Argentino">
                        </a>
                        <div class="p-6 flex-grow">
                            <h5 class="text-xl font-bold mb-3"><a href="{{ url('/viajes') }}#viaje-id-2" class="text-amepp-dark hover:text-amepp-turquesa transition duration-300 no-underline">Colores del Norte Argentino</a></h5>
                            <p class="text-gray-600">Descubre la cultura, paisajes y gastronomía de Salta y Jujuy.</p>
                        </div>
                        <div class="p-6 pt-0 border-t border-gray-100 mt-auto">
                            <small class="text-gray-500 block mb-1">Publicado: 25 de Julio, 2024</small>
                            <small class="text-green-600 font-bold">Fecha del viaje: 10 de Octubre, 2024</small>
                        </div>
                    </div>
                </div>

                <!-- Viaje 3 -->
                <div class="h-full" data-aos="fade-up" data-aos-delay="400">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full hover:-translate-y-2 hover:shadow-xl transition duration-300 flex flex-col">
                        <a href="{{ url('/viajes') }}#viaje-id-3" class="block overflow-hidden h-56">
                            <img src="https://via.placeholder.com/400x250.png?text=Flyer+Viaje+Cataratas" class="w-full h-full object-cover transition duration-300 hover:scale-105 hover:brightness-90" alt="Viaje a Cataratas del Iguazú">
                        </a>
                        <div class="p-6 flex-grow">
                            <h5 class="text-xl font-bold mb-3"><a href="{{ url('/viajes') }}#viaje-id-3" class="text-amepp-dark hover:text-amepp-turquesa transition duration-300 no-underline">Maravilla Natural: Cataratas</a></h5>
                            <p class="text-gray-600">Siente la fuerza de la naturaleza en una de las maravillas del mundo.</p>
                        </div>
                        <div class="p-6 pt-0 border-t border-gray-100 mt-auto">
                            <small class="text-gray-500 block mb-1">Publicado: 20 de Julio, 2024</small>
                            <small class="text-green-600 font-bold">Fecha del viaje: 05 de Noviembre, 2024</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center" data-aos="fade-up">
                <a href="{{ url('/viajes') }}" class="btn-primary text-lg px-10 py-4">Ver Todos los Destinos</a>
            </div>
        </div>
    </section>

    <!-- Sección Noticias -->
    <section id="noticias" class="py-20 bg-amepp-light">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-headings font-bold text-amepp-morado mb-4 text-center relative pb-2 after:content-[''] after:block after:w-16 after:h-1 after:bg-gradient-to-r after:from-amepp-naranja after:to-amepp-rosadofluo after:mx-auto after:mt-2" data-aos="fade-up">Últimas Noticias</h2>
            <p class="text-center text-xl text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Mantente informado sobre las novedades de AMEPP.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Noticia 1 -->
                <div class="h-full" data-aos="flip-left" data-aos-delay="150">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full relative border-t-4 border-amepp-morado flex flex-col hover:-translate-y-2 hover:shadow-xl transition duration-300">
                        <img src="{{ asset('img/Noticias/comision(1).jpg') }}" class="w-full h-52 object-cover" alt="Nuevas Autoridades de Amepp">
                        <div class="p-6 flex-grow">
                            <small class="text-gray-500 block mb-2">15 Octubre, 2023</small>
                            <h5 class="text-xl font-bold text-amepp-dark mb-3">Nuevas Autoridades de Amepp</h5>
                            <p class="text-gray-600 mb-4">AMEPP presenta las nuevas autoridades que van a conducir esta mutual.</p>
                            <a href="#" class="inline-block px-4 py-2 border-2 border-amepp-turquesa text-amepp-turquesa font-bold rounded-full hover:bg-amepp-turquesa hover:text-white transition duration-300 text-sm">Leer Más</a>
                        </div>
                    </div>
                </div>
                <!-- Noticia 2 -->
                <div class="h-full" data-aos="flip-left" data-aos-delay="250">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full relative border-t-4 border-amepp-morado flex flex-col hover:-translate-y-2 hover:shadow-xl transition duration-300">
                        <img src="{{ asset('img/Noticias/asamblea2023(1).jpg') }}" class="w-full h-52 object-cover" alt="Jornada de Salud Preventiva">
                        <div class="p-6 flex-grow">
                            <small class="text-gray-500 block mb-2">10 Octubre, 2023</small>
                            <h5 class="text-xl font-bold text-amepp-dark mb-3">Jornada de Salud Preventiva</h5>
                            <p class="text-gray-600 mb-4">Exitosa jornada de controles médicos gratuitos para nuestros afiliados.</p>
                            <a href="#" class="inline-block px-4 py-2 border-2 border-amepp-turquesa text-amepp-turquesa font-bold rounded-full hover:bg-amepp-turquesa hover:text-white transition duration-300 text-sm">Leer Más</a>
                        </div>
                    </div>
                </div>
                <!-- Noticia 3 -->
                <div class="h-full" data-aos="flip-left" data-aos-delay="350">
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full relative border-t-4 border-amepp-morado flex flex-col hover:-translate-y-2 hover:shadow-xl transition duration-300">
                        <img src="{{ asset('img/Noticias/aumento(1).png') }}" class="w-full h-52 object-cover" alt="Apertura Nueva Sede">
                        <div class="p-6 flex-grow">
                            <small class="text-gray-500 block mb-2">05 Octubre, 2023</small>
                            <h5 class="text-xl font-bold text-amepp-dark mb-3">Apertura Nueva Sede</h5>
                            <p class="text-gray-600 mb-4">Inauguramos una nueva delegación para estar más cerca tuyo.</p>
                            <a href="#" class="inline-block px-4 py-2 border-2 border-amepp-turquesa text-amepp-turquesa font-bold rounded-full hover:bg-amepp-turquesa hover:text-white transition duration-300 text-sm">Leer Más</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Contacto -->
    <section id="contacto" class="py-20 bg-gradient-to-b from-amepp-gray to-amepp-light">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-headings font-bold text-amepp-morado mb-4 text-center relative pb-2 after:content-[''] after:block after:w-16 after:h-1 after:bg-gradient-to-r after:from-amepp-naranja after:to-amepp-rosadofluo after:mx-auto after:mt-2" data-aos="fade-up">Contacto y Afiliación</h2>
            <p class="text-center text-xl text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Estamos aquí para ayudarte. ¡Únete a nuestra gran familia!</p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div data-aos="fade-right">
                    <h4 class="text-2xl font-bold mb-6 text-amepp-dark">Envíanos tu Consulta</h4>
                    <form id="contactForm" class="space-y-4">
                        <div>
                            <label for="contactName" class="block text-gray-700 font-bold mb-2">Nombre Completo</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-amepp-turquesa focus:ring-2 focus:ring-amepp-turquesa/20 transition duration-300" id="contactName" placeholder="Tu Nombre" required>
                        </div>
                        <div>
                            <label for="contactEmail" class="block text-gray-700 font-bold mb-2">Correo Electrónico</label>
                            <input type="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-amepp-turquesa focus:ring-2 focus:ring-amepp-turquesa/20 transition duration-300" id="contactEmail" placeholder="tuemail@ejemplo.com" required>
                        </div>
                        <div>
                            <label for="contactSubject" class="block text-gray-700 font-bold mb-2">Asunto</label>
                            <input type="text" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-amepp-turquesa focus:ring-2 focus:ring-amepp-turquesa/20 transition duration-300" id="contactSubject" placeholder="Ej: Consulta sobre afiliación" required>
                        </div>
                        <div>
                            <label for="contactMessage" class="block text-gray-700 font-bold mb-2">Mensaje</label>
                            <textarea class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-amepp-turquesa focus:ring-2 focus:ring-amepp-turquesa/20 transition duration-300" id="contactMessage" rows="4" placeholder="Escribe tu mensaje aquí..." required></textarea>
                        </div>
                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-amepp-naranja to-amepp-rosadofluo text-white font-bold rounded-full shadow-lg hover:shadow-xl hover:-translate-y-1 transition duration-300 transform">Enviar Mensaje</button>
                    </form>
                </div>
                <div data-aos="fade-left" data-aos-delay="100">
                    <h4 class="text-2xl font-bold mb-6 text-amepp-dark">Información de Contacto</h4>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start text-lg text-gray-700"><i class="bi bi-geo-alt-fill text-amepp-turquesa text-2xl mr-3 mt-1"></i>Calle 9 de Julio, Capital, San Juan</li>
                        <li class="flex items-start text-lg text-gray-700"><i class="bi bi-telephone-fill text-amepp-turquesa text-2xl mr-3 mt-1"></i>(0264) 155890141</li>
                        <li class="flex items-start text-lg text-gray-700"><i class="bi bi-envelope-fill text-amepp-turquesa text-2xl mr-3 mt-1"></i>info@amepp.com.ar</li>
                        <li class="flex items-start text-lg text-gray-700"><i class="bi bi-clock-fill text-amepp-turquesa text-2xl mr-3 mt-1"></i>Lunes a Viernes: 8:00 - 13:00 hs</li>
                    </ul>
                    <h4 class="text-2xl font-bold mb-6 text-amepp-dark">Nuestra Ubicación</h4>
                    <div class="rounded-2xl overflow-hidden shadow-lg h-64 w-full">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3400.34759632338!2d-68.52257672347275!3d-31.542073902340373!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x96816a9c19234ca5%3A0x1fb2eb11194a06bc!2s9%20de%20Julio%20Este%20362%2C%20J5402AMH%20San%20Juan!5e0!3m2!1ses!2sar!4v1699905145508!5m2!1ses!2sar"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
