@extends('layouts.admin')

@section('title', 'Dashboard - AMEPP Admin')

@section('content')
    <div class="row">
        <div class="col-md-12 mb-4">
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-newspaper me-2"></i>Noticias</h5>
                    <p class="card-text">Publicar novedades y anuncios.</p>
                    <a href="{{ route('admin.noticias.index') }}" class="btn btn-light text-warning">Ver Noticias</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-gear-wide-connected me-2"></i>Servicios</h5>
                    <p class="card-text">Gestionar servicios ofrecidos.</p>
                    <a href="{{ route('admin.servicios.index') }}" class="btn btn-light text-info">Ver Servicios</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-easel-fill me-2"></i>Talleres</h5>
                    <p class="card-text">Administrar talleres y cursos.</p>
                    <a href="{{ route('admin.talleres.index') }}" class="btn btn-light text-secondary">Ver Talleres</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-card-checklist me-2"></i>Beneficios</h5>
                    <p class="card-text">Gestionar beneficios para afiliados.</p>
                    <a href="{{ route('admin.beneficios.index') }}" class="btn btn-light text-danger">Ver Beneficios</a>
                </div>
            </div>
        </div>
    </div>
@endsection
