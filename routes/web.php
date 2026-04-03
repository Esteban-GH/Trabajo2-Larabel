<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\escritoriocontrolador;
use App\Http\Controllers\controladordemusica;
use App\Http\Controllers\juegoscontrolador;

Route::get('/', [escritoriocontrolador::class, 'index'])->name('desktop');
Route::get('/musica', [controladordemusica::class, 'index'])->name('musica');
Route::get('/juegos', [juegoscontrolador::class, 'index'])->name('juegos');
Route::get('/juegos/tresraya', function() { return view('juegos.tresraya'); })->name('tresraya');
Route::get('/juegos/snake', function() { return view('juegos.snake'); })->name('snake');
Route::get('/juegos/memoria', function() { return view('juegos.memoria'); })->name('memoria');
Route::get('/juegos/buscaminas', function() { return view('juegos.buscaminas'); })->name('buscaminas');
Route::get('/juegos/flappybird', function() { return view('juegos.flappybird'); })->name('flappybird');