<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\escritoriocontrolador;
use App\Http\Controllers\controladordemusica;
use App\Http\Controllers\juegoscontrolador;
use App\Http\Controllers\AuthControlador;
use App\Http\Controllers\LaresControlador;
use App\Http\Controllers\PanelControlador;


Route::get('/login', [AuthControlador::class, 'showLogin'])->name('login');
Route::post('/login', [AuthControlador::class, 'login']);
Route::get('/registro', [AuthControlador::class, 'showRegistro'])->name('registro');
Route::post('/registro', [AuthControlador::class, 'registro']);
Route::post('/logout', [AuthControlador::class, 'logout'])->name('logout');
Route::get('/sinespacio', function() {
    return view('sinespacio');
})->name('sinespacio')->middleware('auth');


Route::middleware('auth')->group(function () {
    Route::get('/', [escritoriocontrolador::class, 'index'])->name('desktop');
    Route::get('/musica', [controladordemusica::class, 'index'])->name('musica');
    Route::get('/juegos', [juegoscontrolador::class, 'index'])->name('juegos');
    Route::get('/juegos/tresraya', function() { return view('juegos.tresraya'); })->name('tresraya');
    Route::get('/juegos/snake', function() { return view('juegos.snake'); })->name('snake');
    Route::get('/juegos/memoria', function() { return view('juegos.memoria'); })->name('memoria');
    Route::get('/juegos/buscaminas', function() { return view('juegos.buscaminas'); })->name('buscaminas');
    Route::get('/juegos/flappybird', function() { return view('juegos.flappybird'); })->name('flappybird');
    Route::get('/lares', [LaresControlador::class, 'index'])->name('lares');
Route::post('/lares/descargar/{song}', [LaresControlador::class, 'descargar'])->name('lares.descargar');
Route::delete('/musica/eliminar/{song}', [controladordemusica::class, 'eliminar'])->name('musica.eliminar');
Route::get('/panel', [PanelControlador::class, 'index'])->name('panel');
Route::post('/panel', [PanelControlador::class, 'guardar'])->name('panel.guardar');
});