@extends('layouts.admin')

@section('title', 'Gestionar Beneficios')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Beneficios</h1>
        <a href="{{ route('admin.beneficios.create') }}" class="bg-amepp-turquesa hover:bg-amepp-turquesa/90 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300 flex items-center">
            <i class="bi bi-plus-lg mr-2"></i> Nuevo Beneficio
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Orden</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Título</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Vigencia Desde</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Vigencia Hasta</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Estado</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($beneficios as $beneficio)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $beneficio->orden }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $beneficio->titulo }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="flex items-center">
                                    <i class="bi bi-calendar-event mr-2 text-gray-400"></i>
                                    {{ $beneficio->fecha_vigencia_desde->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($beneficio->fecha_vigencia_hasta)
                                    <span class="flex items-center">
                                        <i class="bi bi-calendar-x mr-2 text-gray-400"></i>
                                        {{ $beneficio->fecha_vigencia_hasta->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-green-600 bg-green-50 px-2 py-1 rounded-full text-xs font-medium">Indefinida</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $beneficio->esta_activo ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $beneficio->esta_activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.beneficios.edit', $beneficio) }}" class="text-amepp-turquesa hover:text-amepp-turquesa/70 p-1" title="Editar">
                                        <i class="bi bi-pencil-square text-lg"></i>
                                    </a>
                                    <form action="{{ route('admin.beneficios.destroy', $beneficio) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este beneficio?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 p-1" title="Eliminar">
                                            <i class="bi bi-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="bi bi-card-checklist text-4xl mb-2 text-gray-300"></i>
                                    <p>No hay beneficios registrados.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $beneficios->links() }}
        </div>
    </div>
@endsection
