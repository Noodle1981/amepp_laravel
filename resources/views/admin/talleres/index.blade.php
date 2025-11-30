@extends('layouts.admin')

@section('title', 'Gestionar Talleres')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Talleres</h1>
        <a href="{{ route('admin.talleres.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Taller
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Título</th>
                            <th>Lugar</th>
                            <th>Costo</th>
                            <th>Cupos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($talleres as $taller)
                            <tr>
                                <td>{{ $taller->fecha_taller->format('d/m/Y H:i') }}</td>
                                <td>{{ $taller->titulo }}</td>
                                <td>{{ $taller->lugar }}</td>
                                <td>{{ $taller->moneda }} {{ number_format($taller->costo, 2) }}</td>
                                <td>{{ $taller->cupos_disponibles }}</td>
                                <td>
                                    <span class="badge bg-{{ $taller->esta_activo ? 'success' : 'secondary' }}">
                                        {{ $taller->esta_activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.talleres.edit', $taller) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.talleres.destroy', $taller) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este taller?');">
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
                                <td colspan="7" class="text-center">No hay talleres registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $talleres->links() }}
            </div>
        </div>
    </div>
@endsection
