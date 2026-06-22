<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\EstadoController;
// RUTAS DE LOGIN
Route::get('/', function () {
    return redirect()->route('login');
});

// RUTAS DE AUTENTICACIÓN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// RUTAS DE DASHBOARD
Route::get('/dashboard', function () {
    return view('entregas.index');
})->middleware('auth')->name('dashboard');

  //RUTAS DE GERENCIA
Route::get('/gerencia/{gerencia}/personal', [PersonalController::class, 'index'])
    ->middleware('auth')
    ->name('gerencia.personal');

Route::post('/personal', [PersonalController::class, 'store'])
    ->middleware('auth')
    ->name('personal.store');

Route::patch('/personal/{id}/desactivar', [PersonalController::class, 'desactivar'])
    ->name('personal.desactivar');

Route::patch('/personal/{id}/activar', [PersonalController::class, 'activar'])
    ->name('personal.activar');

Route::get('/personal/{id}/entregas', [EntregaController::class, 'getByPersonal'])
    ->middleware('auth')
    ->name('personal.entregas');

Route::delete('/entregas/{id}', [EntregaController::class, 'destroy'])
    ->middleware('auth')
    ->name('entregas.destroy');

// RUTA DE ENTREGAS
Route::post('/entregas', [EntregaController::class, 'create'])
    ->middleware('auth')
    ->name('entregas.create');  

// RUTAS DE ESTADO
Route::get('/estado/{estado}', [EstadoController::class, 'index'])
    ->middleware('auth')
    ->name('estado.index');
