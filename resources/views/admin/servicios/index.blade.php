@extends('layouts.admin')

@section('title', 'Gestionar Servicios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Servicios</h1>
        <a href="{{ route('admin.servicios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Servicio
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Título</th>
                            <th>Fecha Publicación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($servicios as $servicio)
                            <tr>
                                <td>{{ $servicio->orden }}</td>
                                <td>{{ $servicio->titulo }}</td>
                                <td>{{ $servicio->fecha_publicacion->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $servicio->esta_activo ? 'success' : 'secondary' }}">
                                        {{ $servicio->esta_activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.servicios.edit', $servicio) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.servicios.destroy', $servicio) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este servicio?');">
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
                                <td colspan="5" class="text-center">No hay servicios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $servicios->links() }}
            </div>
        </div>
    </div>
@endsection
