@extends('layouts.admin')

@section('title', 'Gestionar Beneficios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Beneficios</h1>
        <a href="{{ route('admin.beneficios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Beneficio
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
                            <th>Vigencia Desde</th>
                            <th>Vigencia Hasta</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beneficios as $beneficio)
                            <tr>
                                <td>{{ $beneficio->orden }}</td>
                                <td>{{ $beneficio->titulo }}</td>
                                <td>{{ $beneficio->fecha_vigencia_desde->format('d/m/Y') }}</td>
                                <td>{{ $beneficio->fecha_vigencia_hasta ? $beneficio->fecha_vigencia_hasta->format('d/m/Y') : 'Indefinida' }}</td>
                                <td>
                                    <span class="badge bg-{{ $beneficio->esta_activo ? 'success' : 'secondary' }}">
                                        {{ $beneficio->esta_activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.beneficios.edit', $beneficio) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.beneficios.destroy', $beneficio) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este beneficio?');">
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
                                <td colspan="7" class="text-center">No hay beneficios registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $beneficios->links() }}
            </div>
        </div>
    </div>
@endsection
