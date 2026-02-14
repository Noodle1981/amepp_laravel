<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel de Administración - AMEPP')</title>

    <!-- Bootstrap Icons (Keep for icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js for interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-amepp-morado to-amepp-lilaclaro text-white transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0 shadow-xl"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- Logo area -->
            <div class="flex items-center justify-center h-20 border-b border-white/10 bg-black/10">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold tracking-wider hover:text-amepp-turquesa transition">
                    AMEPP <span class="text-amepp-turquesa">Admin</span>
                </a>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-speedometer2 text-xl mr-3"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.users*') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-people-fill text-xl mr-3"></i>
                    Usuarios
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-white/50 uppercase tracking-wider">Contenidos</p>
                </div>

                <a href="{{ route('admin.noticias.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.noticias*') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-newspaper text-xl mr-3"></i>
                    Noticias
                </a>

                <a href="{{ route('admin.beneficios.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.beneficios*') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-card-checklist text-xl mr-3"></i>
                    Beneficios
                </a>

                <a href="{{ route('admin.talleres.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.talleres*') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-easel-fill text-xl mr-3"></i>
                    Talleres
                </a>

                <a href="{{ route('admin.servicios.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.servicios*') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-gear-wide-connected text-xl mr-3"></i>
                    Servicios
                </a>

                <a href="{{ route('admin.viajes.index') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.viajes*') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-airplane-fill text-xl mr-3"></i>
                    Viajes
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-white/50 uppercase tracking-wider">Sistema</p>
                </div>

                <a href="{{ route('admin.audit') }}" class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white/10 transition-colors {{ request()->routeIs('admin.audit') ? 'bg-white/20 font-bold border-l-4 border-amepp-turquesa' : '' }}">
                    <i class="bi bi-shield-check text-xl mr-3"></i>
                    Auditoría
                </a>
            </nav>

            <!-- Bottom Links -->
            <div class="p-4 border-t border-white/10 bg-black/10">
                <a href="{{ url('/') }}" target="_blank" class="flex items-center px-4 py-2 text-sm text-white/80 hover:text-white transition-colors">
                    <i class="bi bi-box-arrow-up-right mr-2"></i> Ver Sitio Público
                </a>
            </div>
        </aside>

        <!-- Overlay for mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-black/50 transition-opacity lg:hidden"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"></div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Top Header -->
            <header class="flex items-center justify-between h-20 px-6 bg-white shadow-sm z-10">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    <h2 class="text-2xl font-bold text-gray-800 hidden sm:block">@yield('title')</h2>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- User Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                            <div class="w-10 h-10 rounded-full bg-amepp-turquesa text-white flex items-center justify-center font-bold text-xl shadow-md">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="text-gray-700 font-medium hidden md:block">{{ Auth::user()->name }}</span>
                            <i class="bi bi-chevron-down text-gray-500 text-sm"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-20 border border-gray-100"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             style="display: none;">
                            
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-amepp-turquesa">
                                <i class="bi bi-person mr-2"></i> Perfil
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-gray-50">
                                    <i class="bi bi-box-arrow-right mr-2"></i> Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-start" role="alert">
                        <i class="bi bi-check-circle-fill text-xl mr-3"></i>
                        <div>
                            <p class="font-bold">¡Éxito!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm flex items-start" role="alert">
                        <i class="bi bi-exclamation-triangle-fill text-xl mr-3"></i>
                        <div>
                            <p class="font-bold">¡Error!</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
