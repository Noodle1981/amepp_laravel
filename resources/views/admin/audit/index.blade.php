@extends('layouts.admin')

@section('title', 'Historial de Auditoría')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Historial de Auditoría</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Fecha y Hora</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Acción</th>
                            <th>Tipo de Contenido</th>
                            <th>Título/Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                            <tr>
                                <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $activity->user_name }}</td>
                                <td>
                                    @if($activity->user_role !== '-')
                                        <span class="badge bg-{{ $activity->user_role === 'admin' ? 'danger' : ($activity->user_role === 'administrativo' ? 'warning' : 'info') }}">
                                            {{ ucfirst($activity->user_role) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $activity->action }}</td>
                                <td><span class="badge bg-secondary">{{ $activity->type }}</span></td>
                                <td>{{ $activity->title }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay registros de actividad.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
