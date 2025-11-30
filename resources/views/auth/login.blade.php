@extends('layouts.public')

@section('title', 'Iniciar Sesión - AMEPP')

@section('styles')
<style>
    body {
        padding-top: 120px;
    }
    .login-container {
        max-width: 400px;
        margin: 0 auto;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="login-container">
        <h2 class="text-center mb-4">Iniciar Sesión</h2>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="card p-4 shadow-sm">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico</label>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label">Recordarme</label>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    Ingresar
                </button>
            </div>

            <div class="mt-3 text-center">
                @if (Route::has('password.request'))
                    <a class="text-decoration-none" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
