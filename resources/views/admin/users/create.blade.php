@extends('layouts.admin')

@section('title', 'Crear Nuevo Usuario')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nuevo Usuario</h1>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label">Rol</label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required onchange="toggleAffiliateType()">
                            <option value="afiliado" {{ old('role') == 'afiliado' ? 'selected' : '' }}>Afiliado</option>
                            <option value="administrativo" {{ old('role') == 'administrativo' ? 'selected' : '' }}>Administrativo</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6" id="affiliate_type_container" style="display: {{ old('role', 'afiliado') == 'afiliado' ? 'block' : 'none' }};">
                        <label for="affiliate_type" class="form-label">Tipo de Afiliado</label>
                        <select class="form-select @error('affiliate_type') is-invalid @enderror" id="affiliate_type" name="affiliate_type">
                            <option value="">Seleccionar Tipo</option>
                            <option value="directo" {{ old('affiliate_type') == 'directo' ? 'selected' : '' }}>Directo (Descuento por sueldo)</option>
                            <option value="socio" {{ old('affiliate_type') == 'socio' ? 'selected' : '' }}>Socio (Cuota/Deudor)</option>
                        </select>
                        @error('affiliate_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAffiliateType() {
            const role = document.getElementById('role').value;
            const container = document.getElementById('affiliate_type_container');
            if (role === 'afiliado') {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
                document.getElementById('affiliate_type').value = '';
            }
        }
        // Run on load to set initial state
        document.addEventListener('DOMContentLoaded', toggleAffiliateType);
    </script>
@endsection
