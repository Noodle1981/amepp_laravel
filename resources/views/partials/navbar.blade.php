    <nav class="navbar navbar-expand-lg fixed-top navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('img/logoamepp2.png') }}" alt="AMEPP Logo" width="100" height="100"
                    class="d-inline-block align-text-top me-2 logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}#principal">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}#quienes-somos">Quiénes Somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/beneficios') }}">Beneficios</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/servicios') }}">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}#noticias">Noticias</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}#contacto">Contacto</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white ms-lg-2 px-3" href="{{ url('/') }}#contacto">Asociate Ahora</a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a class="nav-link ms-lg-2" href="{{ route('login') }}">Ingresar</a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle ms-lg-2" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                @if(Auth::user()->isAdmin() || Auth::user()->isAdministrative())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Mi Cuenta</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
