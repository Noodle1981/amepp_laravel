    <nav class="flex items-center justify-between flex-wrap bg-white/90 backdrop-blur-md p-4 fixed w-full z-50 top-0 shadow-md transition-all duration-300" id="mainEdges">
        <div class="container mx-auto flex flex-wrap items-center justify-between">
            <a class="flex items-center text-amepp-turquesa no-underline hover:no-underline font-bold text-2xl lg:text-4xl" href="{{ url('/') }}">
                <img src="{{ asset('img/logoamepp2.png') }}" alt="AMEPP Logo" class="h-16 w-auto mr-2 logo">
            </a>
            <div class="block lg:hidden">
                <button id="nav-toggle" class="flex items-center px-3 py-2 border rounded text-amepp-turquesa border-amepp-turquesa hover:text-amepp-naranja hover:border-amepp-naranja">
                    <svg class="fill-current h-3 w-3" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><title>Menu</title><path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"/></svg>
                </button>
            </div>
            <div class="w-full flex-grow lg:flex lg:items-center lg:w-auto hidden pt-6 lg:pt-0" id="nav-content">
                <ul class="list-reset lg:flex justify-end flex-1 items-center">
                    <li class="mr-3"><a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-naranja transition duration-300" href="{{ url('/') }}#principal">Inicio</a></li>
                    <li class="mr-3"><a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-naranja transition duration-300" href="{{ url('/') }}#quienes-somos">Quiénes Somos</a></li>
                    <li class="mr-3"><a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-naranja transition duration-300" href="{{ url('/beneficios') }}">Beneficios</a></li>
                    <li class="mr-3"><a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-naranja transition duration-300" href="{{ url('/servicios') }}">Servicios</a></li>
                    <li class="mr-3"><a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-naranja transition duration-300" href="{{ url('/') }}#noticias">Noticias</a></li>
                    <li class="mr-3"><a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-naranja transition duration-300" href="{{ url('/') }}#contacto">Contacto</a></li>
                    
                    <li class="mr-3">
                        <a class="inline-block py-2 px-6 bg-amepp-naranja text-white font-bold rounded-full hover:bg-amepp-rosadofluo hover:-translate-y-1 shadow-lg transition duration-300 transform" href="{{ url('/') }}#contacto">Asociate Ahora</a>
                    </li>

                    @guest
                        <li class="mr-3">
                            <a class="inline-block py-2 px-4 text-gray-700 font-bold no-underline hover:text-amepp-turquesa" href="{{ route('login') }}">Ingresar</a>
                        </li>
                    @endguest

                    @auth
                        <li class="relative group">
                            <button class="flex items-center text-gray-700 font-bold py-2 px-4 hover:text-amepp-turquesa focus:outline-none">
                                {{ Auth::user()->name }}
                                <svg class="h-4 w-4 ml-1 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </button>
                            <!-- Dropdown -->
                            <ul class="absolute hidden text-gray-700 pt-1 group-hover:block bg-white shadow-lg rounded right-0 min-w-[150px] z-50">
                                @if(Auth::user()->isAdmin() || Auth::user()->isAdministrative())
                                    <li><a class="block py-2 px-4 whitespace-no-wrap hover:bg-gray-100" href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                                @else
                                    <li><a class="block py-2 px-4 whitespace-no-wrap hover:bg-gray-100" href="{{ route('dashboard') }}">Mi Cuenta</a></li>
                                @endif
                                <li class="border-t border-gray-200"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left py-2 px-4 whitespace-no-wrap hover:bg-gray-100">Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
