<?php

use Illuminate\Support\Facades\Route;

// Ruta para la página de inicio ('/')
Route::get('/', [App\Http\Controllers\PublicController::class, 'index'])->name('home');

// Ruta para la página de beneficios ('/beneficios')
Route::get('/beneficios', [App\Http\Controllers\PublicController::class, 'beneficios'])->name('beneficios');

// Ruta para la página de servicios ('/servicios')
Route::get('/servicios', [App\Http\Controllers\PublicController::class, 'servicios'])->name('servicios');

// Ruta para la página de talleres ('/talleres')
Route::get('/talleres', [App\Http\Controllers\PublicController::class, 'talleres'])->name('talleres');

// Ruta para la página de viajes ('/viajes')
Route::get('/viajes', [App\Http\Controllers\PublicController::class, 'viajes'])->name('viajes');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin() || auth()->user()->isAdministrative()) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard'); // Vista para afiliados (futuro)
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin,administrativo'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [App\Http\Controllers\AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('users.update');

    Route::get('/audit', [App\Http\Controllers\Admin\AuditController::class, 'index'])->name('audit');

    Route::resource('viajes', App\Http\Controllers\Admin\ViajeController::class);
    Route::resource('servicios', App\Http\Controllers\Admin\ServicioController::class);
    Route::resource('talleres', App\Http\Controllers\Admin\TallerController::class);
    Route::resource('beneficios', App\Http\Controllers\Admin\BeneficioController::class);
    Route::resource('noticias', App\Http\Controllers\Admin\NoticiaController::class);
});

require __DIR__.'/auth.php';