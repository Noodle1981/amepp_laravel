@extends('layouts.admin')

@section('title', 'Gestionar Viajes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Viajes</h1>
        <a href="{{ route('admin.viajes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Viaje
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Destino</th>
                            <th>Fecha Inicio</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($viajes as $viaje)
                            <tr>
                                <td>{{ $viaje->id }}</td>
                                <td>{{ $viaje->nombre }}</td>
                                <td>{{ $viaje->destino_principal }}</td>
                                <td>{{ $viaje->fecha_inicio_viaje->format('d/m/Y') }}</td>
                                <td>{{ $viaje->moneda }} {{ number_format($viaje->precio, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $viaje->estado === 'confirmado' ? 'success' : ($viaje->estado === 'cancelado' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($viaje->estado) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.viajes.edit', $viaje) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.viajes.destroy', $viaje) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este viaje?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay viajes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $viajes->links() }}
            </div>
        </div>
    </div>
@endsection
