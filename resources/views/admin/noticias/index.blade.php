@extends('layouts.admin')

@section('title', 'Gestionar Noticias')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Noticias</h1>
        <a href="{{ route('admin.noticias.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nueva Noticia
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
                            <th>Categoría</th>
                            <th>Estado</th>
                            <th>Destacada</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($noticias as $noticia)
                            <tr>
                                <td>{{ $noticia->fecha_publicacion->format('d/m/Y') }}</td>
                                <td>{{ $noticia->titulo }}</td>
                                <td>{{ $noticia->categoria_noticia }}</td>
                                <td>
                                    <span class="badge bg-{{ $noticia->esta_publicada ? 'success' : 'secondary' }}">
                                        {{ $noticia->esta_publicada ? 'Publicada' : 'Borrador' }}
                                    </span>
                                </td>
                                <td>
                                    @if($noticia->es_destacada)
                                        <span class="badge bg-warning text-dark">Destacada</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.noticias.edit', $noticia) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.noticias.destroy', $noticia) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta noticia?');">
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
                                <td colspan="6" class="text-center">No hay noticias registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $noticias->links() }}
            </div>
        </div>
    </div>
@endsection
