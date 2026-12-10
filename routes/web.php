<?php

use App\Http\Controllers\RolController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\TituloController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\HabilidadController;
use App\Http\Controllers\ProyectoController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [UsuarioController::class, 'index'])->name('usuarios.index');

Route::get('/admin', [UsuarioController::class, 'login'])->name('admin.login');
Route::post('/admin', [UsuarioController::class, 'loginSubmit'])->name('admin.login.submit');
Route::get('/admin/logout', [UsuarioController::class, 'logout'])->name('admin.logout');

// Dashboard (protegido por autenticación)
// Route::middleware(['auth'])->group(function () {
//     Route::get('/admin/dashboard', [UsuarioController::class, 'index'])->name('admin.dashboard');
// });
Route::get('/admin/dashboard', [UsuarioController::class, 'dashboard'])->name('admin.dashboard');

Route::controller(RolController::class)->group(function () {
    Route::get('/roles', 'index');
    Route::post('/roles', 'store');
    Route::get('/roles/{id}', 'edit');
    Route::put('/roles/{id}', 'update');
    Route::patch('/roles/{id}', 'updatePartial');
    Route::delete('/roles/{id}', 'destroy');
});

Route::controller(TituloController::class)->group(function () {
    Route::get('/titulos', 'index')->name('titulos.index');
    Route::get('/titulos/create', 'create')->name('titulos.create');
    Route::post('/titulos', 'store')->name('titulos.store');
    Route::get('/titulos/{id}', 'edit')->name('titulos.edit');
    Route::put('/titulos/{id}', 'update')->name('titulos.update');
    Route::patch('/titulos/{id}', 'updatePartial')->name('titulos.update.partial');
    Route::delete('/titulos/{id}', 'destroy')->name('titulos.destroy');
});

Route::controller(CertificadoController::class)->group(function () {
    Route::get('/certificados', 'index')->name('certificados.index');
    Route::get('/certificados/create', 'create')->name('certificados.create');
    Route::post('/certificados', 'store')->name('certificados.store');
    Route::get('/certificados/{id}', 'edit')->name('certificados.edit');
    Route::put('/certificados/{id}', 'update')->name('certificados.update');
    Route::patch('/certificados/{id}', 'updatePartial')->name('certificados.update.partial');
    Route::delete('/certificados/{id}', 'destroy')->name('certificados.destroy');
});

Route::controller(HabilidadController::class)->group(function () {
    Route::get('/habilidades', 'index')->name('habilidades.index');
    Route::get('/habilidades/create', 'create')->name('habilidades.create');
    Route::post('/habilidades', 'store')->name('habilidades.store');
    Route::get('/habilidades/{id}', 'edit')->name('habilidades.edit');
    Route::put('/habilidades/{id}', 'update')->name('habilidades.update');
    Route::patch('/habilidades/{id}', 'updatePartial')->name('habilidades.update.partial');
    Route::delete('/habilidades/{id}', 'destroy')->name('habilidades.destroy');
});

Route::controller(ProyectoController::class)->group(function () {
    Route::get('/proyectos', 'index')->name('proyectos.index');
    Route::get('/proyectos/create', 'create')->name('proyectos.create');
    Route::post('/proyectos', 'store')->name('proyectos.store');
    Route::get('/proyectos/{id}', 'edit')->name('proyectos.edit');
    Route::put('/proyectos/{id}', 'update')->name('proyectos.update');
    Route::patch('/proyectos/{id}', 'updatePartial')->name('proyectos.update.partial');
    Route::delete('/proyectos/{id}', 'destroy')->name('proyectos.destroy');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
