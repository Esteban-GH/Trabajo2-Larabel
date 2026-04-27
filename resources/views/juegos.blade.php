@extends('layout.layout')

@section('content')
@php
    // Cálculo para evitar el error de variable indefinida
    $totalSongs = auth()->user()->songs()->count();
    if ($totalSongs == 0) $porcentaje = 0;
    elseif ($totalSongs == 1) $porcentaje = 33;
    elseif ($totalSongs == 2) $porcentaje = 66;
    else $porcentaje = 100;

    // Color dinámico según porcentaje
    $colorBarra = ($porcentaje >= 100) ? '#f44336' : (($porcentaje >= 66) ? '#ff9800' : '#4caf50');
@endphp

<div class="app-window">
    <div class="app-titlebar">
        <span>Juegos</span>
        <a href="{{ route('desktop') }}" class="cerrar">✕</a>
    </div>

    {{-- Contenido de los juegos --}}
    <div style="padding:20px; display:flex; flex-wrap:wrap; gap:20px; flex: 1;">
        @foreach($games as $game)
        <div style="display:flex; flex-direction:column; align-items:center; width:90px;">
            <div style="font-size:40px; margin-bottom:6px;">{{ $game->icon }}</div>
            <span style="font-size:12px; text-align:center; font-weight:bold;">{{ $game->name }}</span>
        </div>
        @endforeach
    </div>

    {{-- INDICADOR DE DISCO: Ahora sí se queda adentro --}}
    <div style="position: absolute; bottom: 20px; right: 20px; display: flex; align-items: center; gap: 12px; background: white; padding: 5px;">
        <span style="font-size: 14px; color: #333; font-weight: 500;">Uso de disco</span>
        <div style="width: 200px; height: 22px; background: #eee; border: 1px solid #999; position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden;">
            {{-- Barra de color --}}
            <div style="position: absolute; left: 0; top: 0; height: 100%; width: {{ $porcentaje }}%; background: {{ $colorBarra }}; transition: width 0.3s;"></div>
            {{-- Texto del porcentaje --}}
            <span style="position: relative; z-index: 10; font-size: 12px; font-weight: bold; color: #000;">
                {{ $porcentaje }} %
            </span>
        </div>
    </div>
</div>
@endsection