@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Bienvenido, {{ Auth::user()->name }}</h1>
            <p class="text-gray-600 mt-1">Aquí tienes un resumen de la actividad reciente en AMEPP.</p>
        </div>
        <div>
            <span class="bg-white px-4 py-2 rounded-lg shadow-sm text-sm font-medium text-gray-600 border border-gray-100">
                <i class="bi bi-calendar3 mr-2 text-amepp-turquesa"></i> {{ now()->format('d M, Y') }}
            </span>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Users Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amepp-turquesa hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Usuarios</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\User::count() }}</h3>
                </div>
                <div class="p-3 rounded-full bg-amepp-turquesa/10 text-amepp-turquesa">
                    <i class="bi bi-people-fill text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-600">
                <span class="text-green-500 font-medium"><i class="bi bi-arrow-up-short"></i> Activos</span> en el sistema
            </div>
        </div>

        <!-- Viajes Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amepp-naranja hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Viajes</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">12</h3> <!-- Placeholder count -->
                </div>
                <div class="p-3 rounded-full bg-amepp-naranja/10 text-amepp-naranja">
                    <i class="bi bi-airplane-fill text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-600">
                <span class="text-amepp-naranja font-medium">Próximas salidas</span> programadas
            </div>
        </div>

        <!-- Beneficios Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amepp-rosadofluo hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Beneficios</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">85</h3> <!-- Placeholder count -->
                </div>
                <div class="p-3 rounded-full bg-amepp-rosadofluo/10 text-amepp-rosadofluo">
                    <i class="bi bi-heart-pulse-fill text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-600">
                <span class="text-gray-500">Convenios activos</span> para socios
            </div>
        </div>

        <!-- Noticias Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-amepp-morado hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Noticias</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-1">42</h3> <!-- Placeholder count -->
                </div>
                <div class="p-3 rounded-full bg-amepp-morado/10 text-amepp-morado">
                    <i class="bi bi-newspaper text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-600">
                <span class="text-gray-500">Artículos publicados</span> este mes
            </div>
        </div>
    </div>

    <!-- Quick Actions Grid -->
    <h2 class="text-xl font-bold text-gray-800 mb-6">Accesos Rápidos</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Action: Noticias -->
        <a href="{{ route('admin.noticias.index') }}" class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-amepp-turquesa relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amepp-turquesa/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start">
                <div class="p-3 rounded-lg bg-amepp-turquesa text-white shadow-md group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-newspaper text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amepp-turquesa transition-colors">Noticias</h3>
                    <p class="text-sm text-gray-500 mt-1">Publicar novedades y anuncios para la comunidad.</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <span class="text-sm font-medium text-amepp-turquesa flex items-center group-hover:translate-x-1 transition-transform">
                    Gestionar <i class="bi bi-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- Action: Servicios -->
        <a href="{{ route('admin.servicios.index') }}" class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-amepp-naranja relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amepp-naranja/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start">
                <div class="p-3 rounded-lg bg-amepp-naranja text-white shadow-md group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-gear-wide-connected text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amepp-naranja transition-colors">Servicios</h3>
                    <p class="text-sm text-gray-500 mt-1">Administrar catálogo de servicios ofrecidos.</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <span class="text-sm font-medium text-amepp-naranja flex items-center group-hover:translate-x-1 transition-transform">
                    Gestionar <i class="bi bi-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- Action: Viajes -->
        <a href="{{ route('admin.viajes.index') }}" class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-amepp-morado relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amepp-morado/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start">
                <div class="p-3 rounded-lg bg-amepp-morado text-white shadow-md group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-airplane-fill text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amepp-morado transition-colors">Viajes</h3>
                    <p class="text-sm text-gray-500 mt-1">Configurar destinos y paquetes turísticos.</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <span class="text-sm font-medium text-amepp-morado flex items-center group-hover:translate-x-1 transition-transform">
                    Gestionar <i class="bi bi-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- Action: Talleres -->
        <a href="{{ route('admin.talleres.index') }}" class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-amepp-lilaclaro relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amepp-lilaclaro/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start">
                <div class="p-3 rounded-lg bg-amepp-lilaclaro text-white shadow-md group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-easel-fill text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amepp-lilaclaro transition-colors">Talleres</h3>
                    <p class="text-sm text-gray-500 mt-1">Organizar cursos y talleres disponibles.</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <span class="text-sm font-medium text-amepp-lilaclaro flex items-center group-hover:translate-x-1 transition-transform">
                    Gestionar <i class="bi bi-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- Action: Beneficios -->
        <a href="{{ route('admin.beneficios.index') }}" class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-amepp-rosadofluo relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amepp-rosadofluo/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start">
                <div class="p-3 rounded-lg bg-amepp-rosadofluo text-white shadow-md group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-card-checklist text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amepp-rosadofluo transition-colors">Beneficios</h3>
                    <p class="text-sm text-gray-500 mt-1">Controlar beneficios exclusivos para socios.</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <span class="text-sm font-medium text-amepp-rosadofluo flex items-center group-hover:translate-x-1 transition-transform">
                    Gestionar <i class="bi bi-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- Action: Usuarios -->
        <a href="{{ route('admin.users') }}" class="group bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-amepp-verdepasto relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amepp-verdepasto/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-start">
                <div class="p-3 rounded-lg bg-amepp-verdepasto text-white shadow-md group-hover:scale-110 transition-transform duration-300">
                    <i class="bi bi-people-fill text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-amepp-verdepasto transition-colors">Usuarios</h3>
                    <p class="text-sm text-gray-500 mt-1">Administrar usuarios y permisos del sistema.</p>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <span class="text-sm font-medium text-amepp-verdepasto flex items-center group-hover:translate-x-1 transition-transform">
                    Gestionar <i class="bi bi-arrow-right ml-1"></i>
                </span>
            </div>
        </a>
    </div>
@endsection
